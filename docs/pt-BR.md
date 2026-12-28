# Laravel Activity Log

Este pacote oferece uma solução robusta para registrar logs de atividades (CRUD) e requisições HTTP em aplicações Laravel. Ideal para auditoria, rastreamento de mudanças e análise de histórico.

---

## 🚀 Instalação (Desenvolvimento Local com Link Simbólico)

1. Adicione no `composer.json` do seu projeto principal:

```json
"repositories": [
  {
    "type": "path",
    "url": "../packages/laravel-activity-log",
    "options": {
      "symlink": true
    }
  }
],
"minimum-stability": "dev",
"prefer-stable": true
```

2. Instale o pacote:

```bash
composer require dbmv-tech/dbmv-laravel-activity-log:@dev
```

---

## ⚙️ Configuração

1. Publique o config:

```bash
php artisan vendor:publish --tag=config --provider="DBMV\LaravelActivityLog\ActivityLogServiceProvider"
```

2. Execute as migrations:

```bash
php artisan migrate
```

3. Ative o middleware no `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        \DBMV\LaravelActivityLog\Middleware\DbmvLaravelActivityLogRequestInterceptor::class,
    ],
];
```

---

## 🔁 Registro do Observer (via AbstractModel)

No seu `AbstractModel`:

```php
protected static function booted(): void
{
    static::observe(\DBMV\LaravelActivityLog\Observers\CrudObserver::class);
}
```

E nas suas models, estenda dele:

```php
class User extends AbstractModel
```

---

## ⚙️ Comportamentos configuráveis por model

Você pode adicionar nas models:

```php
public static bool   $dbmv_log_enabled = true;
public static array  $dbmv_log_ignore_changes = ['updated_at'];
public static array  $dbmv_log_ignore_actions = ['restored'];
public static bool   $dbmv_log_ignore_system = true;
public static array  $dbmv_log_ignore_system_except = ['status'];

public static function dbmvLogIgnoreSystemCondition(array $changes): bool
{
    return isset($changes['status']) && $changes['status'] === 'confirmed';
}

public static function dbmvLogHeaders(): array
{
    return [
        'user_id' => auth()->id(),
        'account_id' => auth()->user()?->account_id,
        'request_uuid' => request()->header('x-request-id'),
        'ip_address' => request()->ip(),
    ];
}
```

---

## 🧩 Comandos Artisan

```bash
php artisan dbmv:activity-log:list
php artisan dbmv:activity-log:prune
php artisan dbmv:activity-log:test
php artisan dbmv:activity-log:stats
```

---

## 📦 Produção (Packagist)

Após publicação, remova o `repositories` do composer.json e rode:

```bash
composer remove dbmv-tech/dbmv-laravel-activity-log
composer require dbmv-tech/dbmv-laravel-activity-log
```

---

Feito com ❤️ pela DBMV.