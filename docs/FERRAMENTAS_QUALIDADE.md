# Ferramentas de Qualidade e Seguranca

## Instalar dependencias
```bash
composer install
```

## Rodar testes
```bash
vendor/bin/phpunit
```

## Analise estatica
```bash
vendor/bin/phpstan analyse --memory-limit=512M
```

## Padronizacao de codigo
```bash
vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.php
vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php
```

## Scanner de seguranca (OWASP ZAP)
- Use o baseline scan contra URL de homologacao.
- Exemplo com Docker:
```bash
docker run --rm -t owasp/zap2docker-stable zap-baseline.py -t https://seu-dominio
```
