from utilitarios import *
import json, requests

def load_env(path=".env"):
    config = {}
    with open(path, encoding="utf-8") as arquivo:
        for line in arquivo:
            line = line.strip()
            if line and not line.startswith("#") and "=" in line:
                key, value = line.split("=", 1)
                config[key.strip()] = value.strip().strip("\"'")
    return config

config = load_env()
provider = config.get('PROVIDER', 'Ollama').lower()
default_path = '/v1/chat/completions' if provider == 'lmstudio' else '/api/chat'
url = f"http://{config.get('API_HOST', 'localhost')}:{config.get('API_PORT', '11434')}{config.get('API_CHAT_PATH', default_path)}"
model = config.get("MODEL", "llama3.1:8b-instruct-q4_K_M")

with open("mensagens.json", "r", encoding="utf-8") as arquivo:
    mensagens = json.load(arquivo)

with open("personagem.json", "r", encoding="utf-8") as arquivo:
    system = json.load(arquivo)

dados = {
    "model": model,
    "messages": [system] + mensagens,
    "stream": False
}

while True:
    user_content = input("\033[32mConverse com Fern: \033[0m")
    print()

    dados["messages"].append(
        {
            "role": "user",
            "content": user_content
        }
    )

    try:
        r = requests.post(url, json=dados, timeout=60)
        r.raise_for_status()

        response = r.json()
        ia_message_dict = response["choices"][0]["message"] if provider == 'lmstudio' else response["message"]

        mensagens.append(ia_message_dict)

        write_json(mensagens)
        print(f"\033[38;2;171;71;188m{ia_message_dict["content"]}\033[0m\n")

    except requests.RequestException as e:
        print(f"Erro: {e}")
