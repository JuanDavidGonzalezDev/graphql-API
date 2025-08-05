<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Laravel GraphQL

Book API usando GraphQL

### Ejemplo consulta libros

Query
```JSON
{
  books {
     id
     title
     category {
         name
      }
      user{
        id
        name
      }   
   }
}
```

Response
```JSON
{
    "data": {
        "books": [
            {
                "id": 1,
                "title": "Eligendi qui dolorum.",
                "category": {
                    "name": "iusto"
                },
                "user": {
                    "id": 16,
                    "name": "Mikel Haley"
                }
            },
            {
                "id": 2,
                "title": "Labore qui et.",
                "category": {
                    "name": "id"
                },
                "user": {
                    "id": 17,
                    "name": "Alexandra Legros DVM"
                }
            }
        ]
    }
}
```


### Ejemplo consulta categorias (con paginador)

Query
```JSON
{
  categories(limit: 2, page: 1) {
    data {
      id
      name
    }
    total, 
    per_page,
    current_page,
    last_page,
    has_more_pages

  }
}
```
Response
```JSON
{
    "data": {
        "categories": {
            "data": [
                {
                    "id": 44,
                    "name": "ab"
                },
                {
                    "id": 24,
                    "name": "accusamus"
                }
            ],
            "total": 32,
            "per_page": 2,
            "current_page": 1,
            "last_page": 16,
            "has_more_pages": true
        }
    }
}
```