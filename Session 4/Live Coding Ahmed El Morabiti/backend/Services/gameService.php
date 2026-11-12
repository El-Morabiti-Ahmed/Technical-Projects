<?php
require __DIR__ . "/baseService.php";
require __DIR__ . "/../DAO/gameDAO.php";
require __DIR__ . "/../classes/games.php";


class gameService extends baseService{
    private gameDAO $gameDAO;

    public function __construct()
    {
        $this->gameDAO = new gameDAO;
    }


    public function getAll(){
        $rawData = $this->gameDAO->getAll();
        $data = $rawData === null ? [] : json_decode($rawData, true);
        $games = [];

        foreach ($data as $game) {
            $games[] = new Game(
                $game['id'],
                $game['name'],
                $game['platform']
            );
        }

        return $games;
    }

    public function save($game){
        $games = $this->getall();
        $games[] = $game;
        $this->gameDAO->save($games);
    }


    public function toarray(array $games){
        foreach($games as $game){
            $data = [
                $game->id,
                $game->name,
                $game->platform
            ];
            $game = $data;
        }
        return $games;
    }
}


?>