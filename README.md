# Sistema de Gestão de Clientes (Laravel)

Este é um sistema de gestão de clientes desenvolvido em Laravel 12. Ele permite cadastrar, editar, listar e excluir clientes com suas respectivas fotos de perfil. A interface do usuário é construída utilizando views Blade do Laravel e Bootstrap 5 (carregado via CDN, portanto não requer compilação de frontend com Node.js).

---

## Características Principais

- **Gestão Completa de Clientes (CRUD):** Cadastro de nome completo, telefone, e-mail e foto de perfil.
- **Limpeza Automática do Armazenamento:** Uso de **Model Events do Eloquent** (`deleting` e `updating`) no modelo `Cliente` para excluir automaticamente os arquivos de foto do disco local quando um cliente é excluído ou sua foto é atualizada.
- **Visualização de Imagem:** Modal interativo do Bootstrap 5 para visualizar a foto de perfil em alta resolução ao clicar sobre ela na listagem de clientes.
- **Validações:** Validações incluindo formato de e-mail com domínio completo (exige ponto no domínio, ex: `cliente@dominio.com`).
- **Autenticação:** Sistema integrado simples de login e registro de usuários.

---

## Pré-requisitos

Certifique-se de ter instalado em seu ambiente local:

- **PHP** >= 8.2 (com as extensões `pdo` e `pdo_mysql` habilitadas)
- **Composer**
- **MySQL** ou **MariaDB**

---

## Guia Passo a Passo para Executar o Projeto

Siga estes passos para configurar e rodar o projeto localmente:

### 1. Clonar o repositório e acessar o diretório
Clone o repositório usando o Git e entre na pasta do projeto:
```bash
git clone https://github.com/HeikelV/teste_app.git
cd teste-app
```

### 2. Instalar as dependências do PHP
Baixe e instale as dependências do Laravel via Composer:
```bash
composer install
```

### 3. Configurar o arquivo de ambiente
Crie uma cópia do arquivo `.env.example` e nomeie-a como `.env`:
```bash
cp .env.example .env
```

### 4. Gerar a chave da aplicação
Gere a chave de criptografia única para o seu ambiente:
```bash
php artisan key:generate
```

### 5. Configurar o Banco de Dados (MySQL)
1. Crie um banco de dados vazio no seu servidor MySQL (ex: `teste_app`). Você pode fazer isso executando o comando SQL:
   ```sql
   CREATE DATABASE teste_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Abra o arquivo `.env` e configure as credenciais de conexão do banco de dados na seção abaixo:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=teste_app
   DB_USERNAME=seu_usuario
   DB_PASSWORD=sua_senha
   ```

### 6. Executar migrações e seeders
Crie a estrutura das tabelas e popule o banco com o usuário padrão de testes:
```bash
php artisan migrate --seed
```
> [!NOTE]  
> Caso queira resetar o banco de dados para o estado inicial a qualquer momento, você pode rodar:  
> `php artisan migrate:fresh --seed`

### 7. Criar o link simbólico de armazenamento
O Laravel salva as fotos de perfil no diretório de armazenamento privado `storage/app/public/clientes`. Para torná-las acessíveis publicamente pelo navegador, crie o link simbólico executando:
```bash
php artisan storage:link
```

### 8. Iniciar o servidor de desenvolvimento local
Inicie o servidor local do Laravel:
```bash
php artisan serve
```
O servidor será iniciado tipicamente em [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Opção Alternativa: Executar com Docker (Laravel Sail)

Se você possui apenas o **Docker** instalado em sua máquina (sem PHP ou Composer locais), precisará primeiro instalar as dependências do projeto através de um container temporário para gerar a pasta `vendor` (onde fica localizado o script do Laravel Sail).

Siga os seguintes passos após clonar o projeto:

1. **Instalar dependências do Composer usando um container temporário:**
   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php82-composer:latest \
       composer install --ignore-platform-reqs
   ```
   *(Este comando criará a pasta `vendor/` e baixará todas as dependências necessárias de forma automatizada)*

2. **Subir os containers (aplicação e banco de dados MySQL):**
   ```bash
   ./vendor/bin/sail up -d
   ```

3. **Executar as migrações e seeders dentro do container:**
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```

4. **Criar o link simbólico de storage dentro do container:**
   ```bash
   ./vendor/bin/sail artisan storage:link
   ```

A aplicação estará disponível em [http://localhost](http://localhost). Para encerrar a execução, utilize `./vendor/bin/sail down`.

---

## Testes Automatizados

O sistema conta com testes automatizados integrados (Feature Tests) que validam fluxos de autenticação, restrições e regras de validação nos formulários, upload de fotos e o correto funcionamento do ciclo de vida e eventos do Eloquent (como a exclusão automática de fotos órfãs ao atualizar ou excluir clientes).

Para rodar os testes em seu ambiente local:
```bash
php artisan test
```

Se estiver utilizando o Docker/Sail:
```bash
./vendor/bin/sail test
```

---

## Credenciais de Acesso (Testes)

Ao rodar o comando de migração com seed (`--seed`), será criado o seguinte usuário padrão para que você possa fazer login de imediato:

- **E-mail:** `test@example.com`
- **Senha:** `password`

Você também pode utilizar a tela de registro ("Criar conta") para criar novos usuários diretamente na aplicação.

---

## Estrutura de Limpeza Automática de Fotos

Para garantir que o armazenamento não acumule arquivos órfãos (arquivos que pertenciam a clientes excluídos ou atualizados), a limpeza de fotos está integrada diretamente nas regras do modelo `App\Models\Cliente.php`:

```php
protected static function booted()
{
    // Exclui a foto do armazenamento físico ao deletar o cliente
    static::deleting(function ($cliente) {
        if ($cliente->foto) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($cliente->foto);
        }
    });

    // Exclui a foto antiga do armazenamento físico ao substituir por uma nova foto
    static::updating(function ($cliente) {
        if ($cliente->isDirty('foto') && $cliente->getOriginal('foto')) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($cliente->getOriginal('foto'));
        }
    });
}
```
Isso garante a integridade do armazenamento de forma automática e transparente, seja a exclusão feita pela interface web, pelo console interativo (Tinker), por seeders ou por suítes de teste.

---

## Modelo Relacional

O modelo relacional do banco de dados deste sistema é composto pelas entidades principais descritas abaixo. A representação visual (Diagrama de Entidade-Relacionamento) foi definida utilizando **Mermaid** (que é renderizado nativamente pelo próprio GitHub):

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    CLIENTES {
        bigint id PK
        string nombre
        string telefono
        string email
        string foto
        timestamp created_at
        timestamp updated_at
    }
```

### Detalhes das Tabelas:
- **`users`**: Registra as credenciais dos usuários que possuem acesso para autenticação no sistema.
- **`clientes`**: Registra os dados cadastrados de cada cliente e o caminho de sua respectiva foto de perfil.

### Outras tabelas padrão do Laravel:
O banco de dados também inclui tabelas auxiliares que são padrão do ecossistema do Laravel (para controle de sessões, cache e tarefas em fila):
- **`migrations`**: Histórico e controle de versões das migrações do banco de dados.
- **`sessions`**: Gerenciamento de sessões de usuário no banco de dados.
- **`cache`** e **`cache_locks`**: Armazenamento de dados em cache e controle de locks.
- **`jobs`**, **`job_batches`** e **`failed_jobs`**: Controle e rastreamento de execução de filas de tarefas em segundo plano.
- **`password_reset_tokens`**: Controle de tokens para recuperação de senha.
