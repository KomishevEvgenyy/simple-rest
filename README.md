# simple-rest

Yii2 REST API — returns the sum of even integers from a given array.

## Requirements

- Docker + Docker Compose

## Setup

```bash
git clone <repo>
cd simple-rest
docker compose up -d
docker compose exec php composer install
```

## Run

```bash
make up      # start
make down    # stop
make restart # restart
make shell   # open container shell
```

## Endpoint

### `POST /api/sum-event`

**Request**
```bash
curl -s -X POST http://localhost:8000/api/sum-event \
  -H "Content-Type: application/json" \
  -d '{"numbers": [1, 2, 3, 4, 5, 6]}'
```

**Response `200`**
```json
{ "sum": 12 }
```

**Response `422`** — validation error
```json
{ "errors": { "numbers": ["Numbers must be an array of integers."] } }
```

## Tests

```bash
make test
# or
docker compose exec php ./vendor/bin/phpunit --testdox
```

## Project Structure

```
app/
├── dto/
│   └── SumEventRequest.php          # input data object
├── forms/
│   └── SumEventForm.php             # HTTP validation (Yii2 Model)
├── interfaces/
│   └── EvenSumCalculatorInterface.php
└── services/
    └── EvenSumCalculator.php        # pure domain logic
controllers/
└── SumEventController.php           # HTTP layer, no business logic
tests/
└── unit/services/
    └── EvenSumCalculatorTest.php    # 6 unit tests
config/
└── web.php                          # DI binding, URL rule, JSON parser
```
