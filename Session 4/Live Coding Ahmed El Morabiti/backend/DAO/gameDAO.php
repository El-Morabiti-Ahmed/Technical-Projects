<?php

class gameDAO{
    private static string $JSONfile = __DIR__ . "/../data/games.json";

    public function getall(){
        return file_get_contents(self::$JSONfile);
    }

    public function save($games){
        file_put_contents(self::$JSONfile, json_encode($games));
    }
}
?>