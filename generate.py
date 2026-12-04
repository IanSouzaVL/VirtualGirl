import requests

config = {}
with open(".env", encoding="utf-8") as arquivo:
    for line in arquivo:
        line = line.strip()
        if line and not line.startswith("#") and "=" in line:
            key, value = line.split("=", 1)
            config[key.strip()] = value.strip().strip("\"'")

provider = config.get('PROVIDER', 'Ollama').lower()
default_path = '/v1/chat/completions' if provider == 'lmstudio' else '/api/generate'
url = f"http://{config.get('API_HOST', 'localhost')}:{config.get('API_PORT', '11434')}{config.get('API_GENERATE_PATH', default_path)}"

if provider == 'lmstudio':
    dados = {"model": config.get("MODEL", "local-model"), "messages": [{"role": "user", "content": "Olá"}], "stream": False}
else:
    dados = {"model": config.get("MODEL", "llama3.1:8b-instruct-q4_K_M"), "prompt": "Olá", "stream": False}

try:
    r = requests.post(url, json=dados, timeout=60)
    r.raise_for_status()

    resposta_json = r.json()
    resposta = (resposta_json["choices"][0]["message"]["content"]
                if provider == 'lmstudio' else resposta_json["response"])
    print(resposta)

except requests.RequestException as e:
    print(f"Erro: {e}")
