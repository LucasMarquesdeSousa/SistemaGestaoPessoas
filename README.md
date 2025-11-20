# 🛠️ Instalação e Configuração do Ambiente Laravel no Windows

---

## 📥 Clonar o Repositório

```bash
git clone [URL]
```

---

## ⚙️ Configurar Ambiente de Desenvolvimento no Windows

### 1️⃣ Instalar o PHP

* Baixe a versão **PHP 8.5 VS17 x64**
* Crie uma pasta no disco local:

```
C:\php
```

### 2️⃣ Configurar Variáveis de Ambiente

1. Pesquise por: **Variáveis de Ambiente**
2. Abra **Variáveis de Ambiente**
3. Em **Variáveis do Sistema**, localize e clique em **Path**
4. Clique em **Editar**
5. Adicione o caminho do PHP (exemplo):

```
C:\php
```

6. Salve e feche

👉 Teste se deu certo:

```bash
php --version
```

---

## 🚀 Instalar o Laravel

```bash
composer global require laravel/installer
```

---

## 🛢️ Configurar Banco de Dados (.env)

Abra o arquivo `.env` e configure conforme seu banco MySQL:

```
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario
DB_PASSWORD=senha
```

---

## 🔗 Conectar ao Banco

Execute as migrations:

```bash
php artisan migrate
```

---

## ▶️ Executar o Projeto

```bash
php artisan serve --port=8081
```

---

## 🎉 Pronto!

Seu ambiente Laravel está configurado e rodando no Windows.

