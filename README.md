<p align="center">
    <a href="https://uis.kz" target="_blank">
        <img src="https://uis.kz/wp-content/uploads/2023/03/logo.png" height="100px" alt="Universal Intelligent Solutions LLP">
    </a>
    <h1 align="center">UIS Transfer</h1>
    <br>
</p>

Common interfaces and types for Transfer booking flows.

The package describes what any transfer provider must do and the data it works with. It contains no HTTP
clients and no provider specifics: a provider (e.g. `uiskz/iway`) implements `TransferProviderInterface`,
and an application depends only on the interface.

REQUIREMENTS
------------

The minimum requirement by this project is PHP 8.3.

It is based on [uiskz/travel](https://github.com/uiskz/travel).


INSTALLATION
------------

```
composer require uiskz/transfer
```

TESTS
-----

```
composer install
composer test
```

With Docker:

```
docker compose run --rm php composer install
docker compose run --rm php composer test
```
