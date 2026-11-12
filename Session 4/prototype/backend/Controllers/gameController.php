<?php
require_once __DIR__ . "/../services/gameService.php";

class gameController
{
    private gameService $gameService;

    public function __construct(?gameService $gameService = null)
    {
        $this->gameService = $gameService ?? new gameService();
    }

    public function handle(): void
    {
        header("Content-Type: application/json; charset=utf-8");

        try {
            if ($_SERVER['REQUEST_METHOD'] === "GET") {
                echo json_encode($this->gameService->getAll());
                return;
            }

            if ($_SERVER['REQUEST_METHOD'] === "POST") {
                $data = json_decode(file_get_contents("php://input"), true);
                if (!is_array($data) || !isset($data['name'], $data['platform']) ||
                    !is_string($data['name']) || !is_string($data['platform'])) {
                    throw new InvalidArgumentException("Game name and platform are required.");
                }

                $game = $this->gameService->add($data['name'], $data['platform']);
                http_response_code(201);
                echo json_encode(["message" => "Game added successfully.", "game" => $game]);
                return;
            }

            http_response_code(405);
            echo json_encode(["message" => "Method not allowed."]);
        } catch (InvalidArgumentException $error) {
            http_response_code(400);
            echo json_encode([
                "exception" => "InvalidArgumentException",
                "message" => $error->getMessage()
            ]);
        } catch (Throwable $error) {
            http_response_code(500);
            echo json_encode(["message" => "The server could not complete the request."]);
        }
    }
}

// This controller is the JSON HTTP endpoint used by the frontend.
if (isset($_SERVER['REQUEST_METHOD'])) {
    (new gameController())->handle();
}
