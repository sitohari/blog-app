<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

class Post 
{
    private static $blog_spot =  [
        [
            "title" => "Judul Pertama",
            "slug" => "judul-pertama",
            "author" => "Hendro Tri Dewanto",
            "body" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Commodi, alias error ipsa, sunt tempore adipisci nisi ipsam necessitatibus assumenda maiores consequuntur pariatur illo doloribus sequi, laborum obcaecati dolor distinctio minima modi quae quod! Quibusdam, pariatur? Ipsa, tempora sequi. Blanditiis unde corrupti sapiente libero accusamus ea quidem incidunt quo. Hic praesentium, deleniti commodi magni similique sapiente nulla est dignissimos cumque nesciunt minima et pariatur dolore provident sunt repudiandae vitae, facere impedit necessitatibus consequatur officiis? Repellat amet in odio quod reprehenderit rerum!"
        ],
        [
            "title" => "Judul Kedua",
            "slug" => "judul-kedua",
            "author" => "Aldo Syahputra",
            "body" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Commodi, alias error ipsa, sunt tempore adipisci nisi ipsam necessitatibus assumenda maiores consequuntur pariatur illo doloribus sequi, laborum obcaecati dolor distinctio minima modi quae quod! Quibusdam, pariatur? Ipsa, tempora sequi. Blanditiis unde corrupti sapiente libero accusamus ea quidem incidunt quo. Hic praesentium, deleniti commodi magni similique sapiente nulla est dignissimos cumque nesciunt minima et pariatur dolore provident sunt repudiandae vitae, facere impedit necessitatibus consequatur officiis? Repellat amet in odio quod reprehenderit rerum!"
        ]
];
    public static function all()
    {
        return collect(self::$blog_spot);
    }

    public static function find($slug)
    {
        $posts = static::all();
        return $posts->firstWhere('slug', $slug);
    }
}
