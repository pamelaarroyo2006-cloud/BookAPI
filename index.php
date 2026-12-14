<?php

header("Content-Type: application/json; charset=UTF-8");

$books = [
    [
        "id" => 1,
        "title" => "The Little Prince - Updated",
        "author" => "Antoine de Saint-Exupery",
        "year" => 1943
    ],
    [
        "id" => 2,
        "title" => "Harry Potter",
        "author" => "J.K. Rowling",
        "year" => 1997
    ],
    [
        "id" => 3,
        "title" => "The Alchemist",
        "author" => "Paulo Coelho",
        "year" => 1988
    ]
];

echo json_encode($books, JSON_PRETTY_PRINT);
