gite clone [URL]

CRIAR O AMBIENTE DE DESEMVOLVIMENTO WIN

Baixe a versão 8.5 VS17 x64

Crie uma pasta dentro do disco local
EX: C:\php

depois vai dentro das variaveis de ambiente e adicione dentro de PATH e salve :
Pesquise por: variaveis de ambiente 
                -> Variaveis de ambiente 
                ->Variaveis do sistema
                ->clique em Path
                ->Editar
                ->Cole a URl do PHP
                ->Comando PHP --version


INSTALAR O LARAVEL

composer global require laravel/installer

.env: 
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=porta_do_banco
DB_DATABASE=nome_do_banco
DB_USERNAME=Usuario_do_banco
DB_PASSWORD=Senha do banco

CONECTAR NO BANCO DE DADOS

php artisan migrate

EXECUTAR O PROHETO

php artisan serve --port=8081
