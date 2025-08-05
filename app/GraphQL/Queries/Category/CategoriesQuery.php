<?php

namespace App\GraphQL\Queries\Category;

use Closure;
use GraphQL\Type\Definition\ResolveInfo;
use App\Models\Category;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;


class CategoriesQuery extends Query
{
    protected $attributes = [
        'name' => 'categories'
    ];

    public function type(): Type
    {
        // return Type::listOf(GraphQL::type('Category'));
        return GraphQL::paginate('Category');
    }

    public function args(): array
    {
        return [
            'limit' => [
                'type' => Type::int(),
                'description' => 'Cantidad de categorías por página',
            ],
            'page' => [
                'type' => Type::int(),
                'description' => 'Número de página',
            ],
        ];
    }

    public function resolve($root, array $args, $context, ResolveInfo $info, Closure $getSelectFields)
    {
        $fields = $getSelectFields();
        $limit = $args['limit'] ?? 10;
        $page = $args['page'] ?? 1;

        return Category::with($fields->getRelations())
        ->select($fields->getSelect())
        ->paginate($limit, ['*'], 'page', $page);

        // return Category::paginate($limit, ['*'], 'page', $page);
    }
}