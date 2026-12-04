<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VirtualGirl</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        :root {
            --girl-1: url("./ASSETS/fern1.png");
            --girl-2: url("./ASSETS/fern2.png");
        }
        main {
            background-image: var(--girl-2);
        }
    </style>
</head>
<body>
    
    <main id="main">
        <div class="inpArea">
            <form action=""><input autofocus placeholder="Fale com fern: " type="text" name="msg" id="text"></form>
        </div>
    </main>
    <div class="resp">
        <p id="p"></p>      
            <?php
            $config = [];
            foreach (file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
                [$key, $value] = explode('=', $line, 2);
                $config[trim($key)] = trim($value, " \t\"'");
            }

            $api_host = $config['API_HOST'] ?? 'localhost';
            $api_port = $config['API_PORT'] ?? '11434';
            $provider = strtolower($config['PROVIDER'] ?? 'ollama');
            $api_path = $config['API_CHAT_PATH'] ?? ($provider === 'lmstudio' ? '/v1/chat/completions' : '/api/chat');
            $model = $config['MODEL'] ?? 'llama3.1:8b-instruct-q4_K_M';
            $url = "http://{$api_host}:{$api_port}{$api_path}";

            $curl = curl_init($url);

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Accept: application/json"
            ]);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($curl, CURLOPT_TIMEOUT, 120);

            if (isset($_GET['msg'])) {
                $msg = $_GET['msg'];

                if ($msg == "/clear") {
                    $clear = [];
                    file_put_contents("mensagens.json", json_encode($clear));
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
                };

                $personagem = file_get_contents("personagem.json");
                $personagem_array = [json_decode($personagem, true)];

                $mensagens = file_get_contents("mensagens.json");
                $mensagens_array = json_decode($mensagens, true);
                
                $mensagens_array[] = [
                    "role" => "user",
                    "content" => $msg
                ];

                $m = array_merge($personagem_array, $mensagens_array);

                $dados = ["model" => $model, "messages" => $m, "stream" => false];
                if ($provider === 'ollama') $dados['keep_alive'] = '10m';

                $json = json_encode($dados);

                curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
                
                $resposta_txt = curl_exec($curl);
                if ($resposta_txt === false) {
                    echo '<p>Erro ao conectar à API: ' . htmlspecialchars(curl_error($curl)) . '</p>';
                    exit;
                }
                // true para transformar o txt em array ao enves de objeto
                $resposta_array = json_decode($resposta_txt, true);
                if (!is_array($resposta_array)) {
                    echo '<p>Resposta inválida da API: ' . htmlspecialchars($resposta_txt) . '</p>';
                    exit;
                }

                $resposta = $provider === 'lmstudio'
                    ? $resposta_array['choices'][0]['message']
                    : $resposta_array['message'];
                $p = $resposta["content"];

                $m_novo = array_merge($mensagens_array, [$resposta]);
                $m_json = json_encode($m_novo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

                file_put_contents(
                    "mensagens.json",
                    $m_json
                );
                ?><script>
                    document.getElementById('p').innerText = <?php echo json_encode($p); ?>;
                    // document.getElementById('main').style.backgroundImage = "var(--girl-1)"
                </script><?php
                
            } else {

            } ?>
    </div>
</body>
</html>
