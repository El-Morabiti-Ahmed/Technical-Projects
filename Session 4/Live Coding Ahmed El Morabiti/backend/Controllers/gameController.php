<?php
require __DIR__ . "/../Services/gameService.php";

class gameController{
    private gameService $Service;

    public function __construct()
    {
        $this->Service = new gameService();
    }

    public function handle(){
        if($_SERVER['REQUEST_METHOD'] === "GET"){
            echo json_encode($this->Service->toarray($this->Service->getall()));
            return;
        }

        if($_SERVER['REQUEST_METHOD'] === "POST"){
            $rawNew = file_get_contents("php://input");
            $new = json_decode($rawNew, true);

            if (!is_array($new) || empty($new['name']) || empty($new['platform'])) {
                http_response_code(400);
                echo json_encode(["message" => "Game name and platform are required."]);
                return;
            }

            $games = $this->Service->getall();
            $new['id'] = $games === [] ? 1 : max(array_map(fn($game) => $game->id, $games)) + 1;
            $game = new Game($new['id'], trim($new['name']), trim($new['platform']));
            $this->Service->save($game);
            echo json_encode(["message" => "Game added successfully.", "game" => $game]);
            return;
        }

        http_response_code(405);
        echo json_encode(["message" => "Method not allowed."]);
    }
}
header("Content-Type: application/json");

$controller = new gameController;
$controller->handle();
?>
