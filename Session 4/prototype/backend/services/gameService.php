<?php
require_once __DIR__ . "/../dao/gameDAO.php";

class gameService
{
    private gameDAO $gameDAO;

    public function __construct(?gameDAO $gameDAO = null)
    {
        $this->gameDAO = $gameDAO ?? new gameDAO();
    }

    /** @return Game[] */
    public function getAll(): array
    {
        return $this->gameDAO->getAll();
    }

    public function add(string $name, string $platform): Game
    {
        $name = trim($name);
        $platform = trim($platform);
        if ($name === '' || $platform === '') {
            throw new InvalidArgumentException("Game name and platform are required.");
        }

        $nextId = 1;
        foreach ($this->gameDAO->getAll() as $game) {
            $nextId = max($nextId, $game->id + 1);
        }
        $game = new Game($nextId, $name, $platform);
        $this->gameDAO->save($game);
        return $game;
    }
}
