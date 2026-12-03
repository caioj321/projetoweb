Trabalho: Biblioteca 

Integrantes
Caio Eduardo Januario — PHP, HTML, Database, Laravel

Victor Israel Michaili Rosa da Costa — CSS, Implementação do composer, MVC, Orientação de Objetos

Como rodar

Pré-requisitos
IDE para visualizar o código

XAMPP -> https://www.apachefriends.org/pt_br/index.html

Composer -> https://getcomposer.org/

Laravel -> https://laravel.com/

Insomnia Rest -> https://insomnia.rest/ 

Passo a passo

- Baixe o arquivo ZIP do repósitorio

- Extraia o conteúdo do ZIP numa pasta

- Abra o XAMPP e inicie Apache e MySQL

- Acesse `http://localhost/phpmyadmin`

- Crie uma database nova com o nome  `laravel_teste_db`

- Copie este comando no terminal `cp .env.example .env` para copiar o env

- No terminal coloque `composer install`

- Depois gere sua chave com `php artisan key:generate`

- E depois coloque `composer global require laravel/installer` para realizar a instalação do laravel

- Com o composer e o laravel instalados, execute o comando `touch database/database.sqlite php artisan migrate` para realizar a migração das tabelas para o banco de dados

- Coloque este comando `php artisan migrate:fresh` para garantir que não há nenhum dado desnecessário
  
- E coloque `php artisan serve` para iniciar o projeto

- Acesse `http://localhost:8000` 

- Realize o cadastro e faça Login

**TESTES DA API FORAM REALIZADOS UTILIZANDO O CLIENTE HTTP INSOMNIA REST **

- Baixe o arquivo "testes API"

- Abrir o Insomnia

- No menu do scratch pad, clique nos 3 pontos

- Clique na sessão "import" clique na opção "From File"

- Importe o arquivo testesAPI

- Realize os testes

~~**Em caso de erro**~~

~~Certifique de o autoload.php está instalado, caso contrário verifique com o grupo o erro~~

~~Após isso coloque o comando `composer serve`~~

~~Caso o código não esteja funcionando por conta do composer coloque os seguintes comandos:~~
~~`composer dump-autoload`~~
~~`php -r "require 'vendor/autoload.php'; var_dump(class_exists('Dotenv\Dotenv'));"`~~


