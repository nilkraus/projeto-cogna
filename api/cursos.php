<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/config.php';

function sendResponse(int $statusCode, bool $success, string $message, array $data = []): void
{
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sanitizeInput(?string $value): string
{
    return trim((string) $value);
}

function validateCourse(array $course): array
{
    $requiredFields = ['nome', 'modalidade', 'duracao', 'area', 'descricao'];

    foreach ($requiredFields as $field) {
        if (empty($course[$field])) {
            sendResponse(422, false, "O campo {$field} e obrigatorio.");
        }
    }

    return [
        'nome' => sanitizeInput($course['nome']),
        'modalidade' => sanitizeInput($course['modalidade']),
        'duracao' => sanitizeInput($course['duracao']),
        'area' => sanitizeInput($course['area']),
        'descricao' => sanitizeInput($course['descricao'])
    ];
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $statement = $pdo->query('SELECT id, nome, modalidade, duracao, area, descricao, criado_em FROM cursos ORDER BY id DESC');
        $courses = $statement->fetchAll();

        sendResponse(200, true, 'Cursos listados com sucesso.', $courses);
    }

    if ($method === 'POST') {
        $body = json_decode(file_get_contents('php://input'), true);

        if (!is_array($body)) {
            sendResponse(400, false, 'JSON invalido enviado na requisicao.');
        }

        $course = validateCourse($body);

        $statement = $pdo->prepare(
            'INSERT INTO cursos (nome, modalidade, duracao, area, descricao) VALUES (:nome, :modalidade, :duracao, :area, :descricao)'
        );

        $statement->execute($course);

        $course['id'] = (int) $pdo->lastInsertId();

        sendResponse(201, true, 'Curso cadastrado com sucesso.', $course);
    }

    sendResponse(405, false, 'Metodo nao permitido. Use GET ou POST.');
} catch (PDOException $error) {
    sendResponse(500, false, 'Erro ao processar a solicitacao no servidor.', [
        'details' => $error->getMessage()
    ]);
}
