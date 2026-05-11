<?php
 require_once __DIR__ . '/../core/Request.php';
 require_once __DIR__ . '/../core/FirestoreClient.php';

 class HealthController {
    public function index(): void {
        Response::json([
            'status' => 'ok',
            'message' => 'Backend Funcionando'
             ]);
    }
    public function firebase(): void{
        try {
            Response::json([
                'status' => 'ok',
                'message' => 'conexion con la BD'
            ]);
        } catch (exception $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
 }
?>