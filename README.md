# VirtualGirl

VirtualGirl é um protótipo de uma interface de conversa com uma personagem virtual. Atualmente, o projeto apresenta a interface da personagem Fern, mantém o histórico da conversa em um arquivo JSON e envia as mensagens para um modelo de linguagem local através de uma API compatível com Ollama ou LM Studio.

O projeto ainda está em uma fase inicial. A interface e a comunicação básica com o modelo funcionam como uma prova de conceito; a arquitetura completa descrita abaixo ainda não foi implementada.

## Visão futura

A ideia é transformar o protótipo em uma arquitetura completa para personagens virtuais:

- Uma IA identifica o contexto da conversa e decide quando uma nova imagem de fundo deve ser criada.
- Imagens já geradas são cadastradas em um banco de dados com informações de contexto, podendo ser reutilizadas quando forem adequadas à situação.
- As imagens de fundo não precisam ser geradas novamente quando uma imagem compatível já existir.
- Outra IA classifica a resposta do modelo com base em uma lista de tags específicas de cada personagem.
- Por exemplo, uma resposta de raiva pode receber a tag `[angry]`.
- O programa consulta no banco a imagem correspondente à tag e altera a aparência da personagem no site.
- O banco também poderá armazenar personagens, estados emocionais, imagens, contextos e relações entre esses dados.

Essa arquitetura de geração, classificação, armazenamento e reutilização de imagens ainda não foi implementada. Neste momento, as imagens disponíveis estão na pasta [`ASSETS`](ASSETS/), que contém os recursos visuais usados pelo protótipo, incluindo os fundos e imagens da personagem.

## Estado atual

O protótipo possui:

- Interface web em PHP, HTML e CSS.
- Comunicação com modelos locais usando Ollama ou LM Studio.
- Seleção do provedor, host, porta, endpoints e modelo pelo arquivo `.env`.
- Histórico persistente em [`mensagens.json`](mensagens.json).
- Personalidade da personagem em [`personagem.json`](personagem.json).
- Comando `/clear` para limpar o histórico da conversa.
- Imagens e recursos visuais em [`ASSETS`](ASSETS/).

## Requisitos

- XAMPP com Apache e PHP.
- Um servidor de modelo local:
  - [Ollama](https://ollama.com/) ou
  - [LM Studio](https://lmstudio.ai/).
- Um modelo de linguagem compatível com o servidor escolhido.
- Python e `requests` apenas se quiser testar o cliente de terminal [`chat.py`](chat.py).

## Instalação no Linux

### 1. Baixar o projeto

Clone o repositório dentro da pasta pública do XAMPP:

```bash
cd /opt/lampp/htdocs
git clone URL_DO_REPOSITORIO VirtualGirl
```

Se o projeto já estiver baixado, confirme que ele está em:

```text
/opt/lampp/htdocs/VirtualGirl
```

### 2. Iniciar o Apache

```bash
sudo /opt/lampp/lampp startapache
```

### 3. Instalar e preparar o Ollama

Instale o Ollama seguindo a documentação oficial e baixe um modelo, por exemplo:

```bash
ollama pull llama3.1:8b-instruct-q4_K_M
ollama serve
```

Por padrão, a API do Ollama usa a porta `11434` e o endpoint de chat:

```text
http://localhost:11434/api/chat
```

Configure o `.env` assim quando o Ollama estiver na mesma máquina do Apache:

```env
# Valores aceitos para PROVIDER: Ollama ou LMStudio
PROVIDER=Ollama
API_HOST=localhost
API_PORT=11434
API_CHAT_PATH=/api/chat
API_GENERATE_PATH=/api/generate
MODEL=llama3.1:8b-instruct-q4_K_M
```

Se o Ollama estiver em outro computador, use o IP desse computador em `API_HOST` e verifique se ele aceita conexões pela rede.

## Instalação no Windows

### 1. Baixar o projeto

Clone ou copie o projeto para:

```text
C:\xampp\htdocs\VirtualGirl
```

### 2. Iniciar o Apache

Abra o **XAMPP Control Panel** e clique em **Start** na linha do Apache.

### 3. Usar Ollama

Instale o Ollama para Windows e baixe o modelo:

```powershell
ollama pull llama3.1:8b-instruct-q4_K_M
```

O Ollama normalmente fica disponível em:

```text
http://localhost:11434/api/chat
```

Use no `.env`:

```env
# Valores aceitos para PROVIDER: Ollama ou LMStudio
PROVIDER=Ollama
API_HOST=localhost
API_PORT=11434
API_CHAT_PATH=/api/chat
API_GENERATE_PATH=/api/generate
MODEL=llama3.1:8b-instruct-q4_K_M
```

## Usar LM Studio

1. Abra o LM Studio.
2. Baixe um modelo pela aba de modelos.
3. Carregue o modelo baixado.
4. Abra a área **Local Server**.
5. Inicie o servidor e confirme a porta exibida. Normalmente é `1234`.
6. Use o nome/identificador do modelo exibido pelo LM Studio no campo `MODEL`.

Para LM Studio, a API compatível com OpenAI normalmente usa:

```text
http://localhost:1234/v1/chat/completions
```

Exemplo de `.env`:

```env
# Valores aceitos para PROVIDER: Ollama ou LMStudio
PROVIDER=LMStudio
API_HOST=localhost
API_PORT=1234
API_CHAT_PATH=/v1/chat/completions
API_GENERATE_PATH=/v1/completions
MODEL=qwen_qwen3.5-4b
```

Se o LM Studio estiver em outro computador, substitua `localhost` pelo IP dele. O servidor precisa estar configurado para aceitar conexões de rede e a porta precisa estar liberada no firewall.

O valor de `MODEL` precisa corresponder ao identificador aceito pelo servidor. Para conferir os modelos disponíveis em uma API compatível com OpenAI, tente:

```bash
curl http://localhost:1234/v1/models
```

No Windows, o mesmo endereço pode ser aberto no navegador ou testado no PowerShell.

## Acessar o site

Com o Apache e o servidor de IA em execução, abra:

```text
http://localhost/VirtualGirl/
```

Digite uma mensagem no campo da página e pressione Enter. O histórico é salvo em `mensagens.json`.

Para limpar a conversa, envie:

```text
/clear
```

## Testar pelo terminal com Python

Na pasta do projeto, instale a dependência:

```bash
python3 -m pip install requests
```

Depois execute:

```bash
python3 chat.py
```

O script também lê o `.env` e usa o provedor configurado nele.

## Estrutura principal

```text
VirtualGirl/
├── ASSETS/           # Imagens e recursos visuais do protótipo
├── CSS/              # Folhas de estilo
├── .env              # Provedor, host, porta, endpoints e modelo
├── index.php         # Interface web e comunicação com a API
├── chat.py           # Cliente de conversa pelo terminal
├── generate.py       # Teste de geração simples
├── mensagens.json    # Histórico atual da conversa
├── personagem.json   # Personalidade e contexto da personagem
└── utilitarios.py    # Funções auxiliares do cliente Python
```

## Solução de problemas

- **Não conecta à API:** confirme se Ollama ou LM Studio está em execução, revise `API_HOST` e `API_PORT` e teste o endpoint com `curl`.
- **Modelo não encontrado:** confira o nome em `MODEL`; no Ollama, use `ollama list`, e no LM Studio, consulte `/v1/models`.
- **LM Studio não recebe mensagens de outro computador:** habilite o acesso pela rede no servidor e libere a porta no firewall.
- **A página não abre:** confirme se o Apache está iniciado e se os arquivos estão dentro de `htdocs`.
- **A resposta demora:** modelos maiores exigem mais memória e podem levar mais tempo para responder.

## Licença e estágio do projeto

Este projeto é um protótipo em desenvolvimento. A arquitetura de banco de dados, geração de imagens, classificação de emoções, sistema de tags e reutilização inteligente de imagens fazem parte do planejamento futuro.
