# Portal Utils
 _Ferramentas genéricas do Portal da Educação da CPB_

## Requisitos

- Laravel >=10.0
- PHP >=8.1

## Instalação

```sh
composer require casa-publicadora-brasileira/portal-utils
```

## Classes

- Response

## Enums

- HttpCodesEnum
- ResponseEnum

## Exemplos

### Response

Essa biblioteca conta com três métodos públicos de resposta de API.

Sucesso:
_Tendo como todos os parâmetros opcionais._

```php
<?php

use CasaPublicadoraBrasileira\PortalUtils\HTTP\Response;

return Response::success('Sucesso ao buscar os dados', ['id' => 1, 'name' => 'Teste']);
```


Erro:
_Tendo como todos os parâmetros opcionais._

```php
<?php

use CasaPublicadoraBrasileira\PortalUtils\HTTP\Response;

catch (Exception $e) {
    return Response::error('Erro ao buscar os dados', $e);
}
```


Warning:
_Tendo como todos os parâmetros opcionais._

```php
<?php

use CasaPublicadoraBrasileira\PortalUtils\HTTP\Response;

return Response::warning('E-mail já cadastrado', ['email' => 'teste@teste.com'], [], 200);
```

### Telescope local

Cria o arquivo SQLite e as tabelas do Telescope. Só roda com `APP_ENV=local`. Se o Telescope não estiver na conexão `sqlite`, ou se o arquivo dela não for `database/database.sqlite`, o comando para sem criar nada.

```sh
php artisan telescope:init
```

### Cacheable

Trait para guardar um registro em cache. Guarda só os atributos, nunca o objeto, para que outra API possa ler a mesma chave.

```php
use CasaPublicadoraBrasileira\PortalUtils\Models\Cacheable;

class Product extends Model
{
    use Cacheable;

    const CACHE_KEY = 'PRODUCT';
}

Product::cached(10);        // null se não existir
Product::cachedOrFail(10);  // 404 se não existir
Product::clearCached(10);   // limpa um
Product::clearCached();     // limpa todos
```

Pelo console:

```sh
php artisan model-cache:clear Product
php artisan model-cache:clear Product 10
php artisan model-cache:clear Store/Product 10
```

O prazo padrão é de 7 dias. Para mudar em um model:

```php
protected static function cacheDays(): int
{
    return 1;
}
```

Sem closure, a busca é pela chave primária (`find`). Para qualquer outra busca, passe uma chave com nome próprio e a closure:

```php
Product::cached("slug_{$slug}", fn () => Product::firstWhere('slug', $slug));
Product::clearCached("slug_{$slug}");
```

```sh
php artisan model-cache:clear Product slug_caneta
```

- Tudo o que muda o resultado da closure precisa estar na chave.
- A closure devolve um model ou `null`. Relações carregadas com `with` não vão para o cache.
- Limpar uma chave não limpa a outra do mesmo registro. Na dúvida, limpe o model inteiro.
