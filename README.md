# Sistema de Controle de Acesso com Middleware no Laravel

## Sobre o Projeto

Este projeto foi desenvolvido utilizando o framework Laravel com o objetivo de demonstrar a criação e utilização de middlewares para controle de acesso em aplicações web.

O sistema simula um painel financeiro que só pode ser acessado durante o horário comercial, entre 08:00 e 18:00. Caso o usuário tente acessar o painel fora desse período, o sistema bloqueia o acesso e redireciona automaticamente para uma tela de aviso.

---

# Objetivo da Atividade

Muitas empresas utilizam restrições de horário em sistemas internos para aumentar a segurança e evitar acessos indevidos fora do expediente.

O objetivo desta atividade foi criar um middleware personalizado chamado `CheckBusinessHours`, responsável por:

* interceptar as requisições da rota do painel;
* verificar o horário atual do servidor;
* permitir acesso apenas entre 08:00 e 18:00;
* bloquear acessos fora do horário comercial;
* redirecionar o usuário para uma página de aviso.

---

# Tecnologias Utilizadas

* PHP 8
* Laravel 12
* Blade
* HTML5
* CSS / TailwindCSS
* Git
* GitHub

---

# Estrutura do Projeto

```plaintext id="mjlwm7"
app/
 └── Http/
      └── Middleware/
           └── CheckBusinessHours.php

resources/
 └── views/
      ├── welcome.blade.php
      ├── painel.blade.php
      └── bloqueado.blade.php

routes/
 └── web.php
```

---

# Funcionamento do Middleware

O middleware verifica a hora atual do servidor utilizando:

```php id="wjlwm9"
$hour = date('H');
```

Em seguida, é feita a validação:

```php id="93jlwm"
if ($hour < 8 || $hour >= 18)
```

Se o acesso estiver fora do horário permitido:

* o usuário é redirecionado para `/acesso-bloqueado`.

Caso contrário:

* o acesso ao painel é liberado normalmente.

---

# Criação do Middleware

O middleware foi criado utilizando o comando Artisan:

```bash id="3jlwm4"
php artisan make:middleware CheckBusinessHours
```

Arquivo criado:

```plaintext id="jlwm8k"
app/Http/Middleware/CheckBusinessHours.php
```

---

# Registro do Middleware

O middleware foi registrado no arquivo:

```plaintext id="jlwm3p"
bootstrap/app.php
```

Utilizando um alias:

```php id="jlwm4v"
$middleware->alias([
    'business.hours' => \App\Http\Middleware\CheckBusinessHours::class,
]);
```

---

# Aplicação do Middleware

O middleware foi aplicado na rota do painel:

```php id="jlwm0m"
Route::get('/painel', function () {
    return view('painel');
})->middleware('business.hours');
```

---

# Telas do Sistema

## Home

Tela inicial do sistema com acesso ao painel financeiro.

## Painel Financeiro

Tela acessível apenas dentro do horário permitido.

## Acesso Bloqueado

Tela exibida quando o usuário tenta acessar o painel fora do horário comercial.

---

# Como Executar o Projeto

## Clonar o repositório

```bash id="jlwm1b"
git clone URL_DO_REPOSITORIO
```

---

## Acessar a pasta do projeto

```bash id="jlwm5r"
cd sistema-cursos
```

---

## Instalar as dependências

```bash id="jlwm2x"
composer install
```

---

## Instalar dependências do frontend

```bash id="jlwm7n"
npm install
```

---

## Configurar o arquivo `.env`

```bash id="jlwm5z"
cp .env.example .env
```

---

## Gerar a chave da aplicação

```bash id="jlwm8e"
php artisan key:generate
```

---

## Executar o servidor

```bash id="jlwm4k"
php artisan serve
```

---

## Executar o Vite

```bash id="jlwm9f"
npm run dev
```

---

# Rotas do Sistema

| Rota                | Função                           |
| ------------------- | -------------------------------- |
| `/`                 | Página inicial                   |
| `/painel`           | Painel protegido pelo middleware |
| `/acesso-bloqueado` | Tela de bloqueio                 |

---

# Conceitos Aplicados

* Criação de middlewares personalizados
* Interceptação de requisições HTTP
* Controle de acesso por horário
* Rotas protegidas
* Redirecionamento de usuários
* Views Blade
* Organização MVC no Laravel

---

# Conclusão

O desenvolvimento deste projeto permitiu compreender o funcionamento dos middlewares no Laravel e sua importância na segurança de aplicações web.

Com a implementação do middleware `CheckBusinessHours`, foi possível controlar o acesso ao painel financeiro de forma simples e eficiente, simulando uma situação real utilizada em sistemas corporativos e ERPs.
