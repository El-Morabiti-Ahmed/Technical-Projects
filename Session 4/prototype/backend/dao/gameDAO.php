<?php
require_once __DIR__ . "/../classes/games.php";

class gameDAO
{
    private string $jsonFile;

    public function __construct(?string $jsonFile = null)
    {
        $this->jsonFile = $jsonFile ?? __DIR__ . "/../data/games.json";
    }

    /** @return Game[] */
    public function getAll(): array
    {
        $rawData = file_get_contents($this->jsonFile);
        if ($rawData === false) {
            throw new RuntimeException("Unable to read the games data file.");
        }
        $data = json_decode($rawData, true);
        if (!is_array($data)) {
            throw new RuntimeException("The games data file contains invalid JSON.");
        }

        $games = [];
        foreach ($data as $item) {
            if (!isset($item['id'], $item['name'], $item['platform'])) {
                throw new RuntimeException("The games data file contains an invalid game.");
            }
            $games[] = new Game((int) $item['id'], (string) $item['name'], (string) $item['platform']);
        }
        return $games;
    }

    public function save(Game $game): void
    {
        $games = $this->getAll();
        $games[] = $game;
        $json = json_encode($games, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($json === false || file_put_contents($this->jsonFile, $json, LOCK_EX) === false) {
            throw new RuntimeException("Unable to save the game.");
        }
    }
}
