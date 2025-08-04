<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\models\User;
use App\models\Category;
use App\models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Toha',
            'username' => 'Tohari',
            'email' => 'tohari01@gmail.com',
            'password' => bcrypt('1234567')
        ]);

        // User::create([
        //     'name' => 'Aldo Syahputra',
        //     'email' => 'Aldosyahputra12@gmail.com',
        //     'password' => bcrypt('1234567')
        // ]);

        User::factory(5)->create();

        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming'
        ]);

        Category::create([
            'name' => 'Food',
            'slug' => 'food'
        ]);
        
        Category::create([
            'name' => 'Personal',
            'slug' => 'personal'
        ]);

        // Category::create([
        //     'name' => 'Personal',
        //     'slug' => 'personal'
        // ]);

        Post::factory(20)->create();

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'slug' => 'judul-pertama',
        //     'excerpt'=> 'Lorem ipsum dolor sit amet',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus consequuntur, aspernatur debitis eius saepe voluptatem necessitatibus recusandae! Ducimus fuga ea, enim a, iusto praesentium earum deleniti maiores accusantium, quos quod voluptates reprehenderit autem tenetur quibusdam soluta odit voluptatum? Quaerat ullam dolorum veritatis, quis iste fugit eos incidunt ipsum. Cum ab numquam natus ipsa quasi repudiandae tempora iure quam earum obcaecati. Laborum, earum recusandae similique et dolorum voluptatibus, ipsa sapiente, vel praesentium eligendi vero quisquam tempora. Reprehenderit, provident veritatis obcaecati praesentium esse eligendi pariatur? Delectus quas consequuntur asperiores neque maxime iusto aperiam fugit illo alias repellat! Soluta, id! Tempora distinctio ex consequatur sint, nisi, odit repudiandae ipsum eum voluptas saepe excepturi, vitae ad dolorum neque culpa dicta doloremque delectus itaque unde?',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Kedua',
        //     'slug' => 'judul-kedua',
        //     'excerpt'=> 'Lorem ipsum dolor sit amet',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus consequuntur, aspernatur debitis eius saepe voluptatem necessitatibus recusandae! Ducimus fuga ea, enim a, iusto praesentium earum deleniti maiores accusantium, quos quod voluptates reprehenderit autem tenetur quibusdam soluta odit voluptatum? Quaerat ullam dolorum veritatis, quis iste fugit eos incidunt ipsum. Cum ab numquam natus ipsa quasi repudiandae tempora iure quam earum obcaecati. Laborum, earum recusandae similique et dolorum voluptatibus, ipsa sapiente, vel praesentium eligendi vero quisquam tempora. Reprehenderit, provident veritatis obcaecati praesentium esse eligendi pariatur? Delectus quas consequuntur asperiores neque maxime iusto aperiam fugit illo alias repellat! Soluta, id! Tempora distinctio ex consequatur sint, nisi, odit repudiandae ipsum eum voluptas saepe excepturi, vitae ad dolorum neque culpa dicta doloremque delectus itaque unde?',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ketiga',
        //     'slug' => 'judul-ketiga',
        //     'excerpt'=> 'Lorem ipsum dolor sit amet',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus consequuntur, aspernatur debitis eius saepe voluptatem necessitatibus recusandae! Ducimus fuga ea, enim a, iusto praesentium earum deleniti maiores accusantium, quos quod voluptates reprehenderit autem tenetur quibusdam soluta odit voluptatum? Quaerat ullam dolorum veritatis, quis iste fugit eos incidunt ipsum. Cum ab numquam natus ipsa quasi repudiandae tempora iure quam earum obcaecati. Laborum, earum recusandae similique et dolorum voluptatibus, ipsa sapiente, vel praesentium eligendi vero quisquam tempora. Reprehenderit, provident veritatis obcaecati praesentium esse eligendi pariatur? Delectus quas consequuntur asperiores neque maxime iusto aperiam fugit illo alias repellat! Soluta, id! Tempora distinctio ex consequatur sint, nisi, odit repudiandae ipsum eum voluptas saepe excepturi, vitae ad dolorum neque culpa dicta doloremque delectus itaque unde?',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);

        // Post::create([
        //     'title' => 'Judul Keempat',
        //     'slug' => 'judul-keempat',
        //     'excerpt'=> 'Lorem ipsum dolor sit amet',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus consequuntur, aspernatur debitis eius saepe voluptatem necessitatibus recusandae! Ducimus fuga ea, enim a, iusto praesentium earum deleniti maiores accusantium, quos quod voluptates reprehenderit autem tenetur quibusdam soluta odit voluptatum? Quaerat ullam dolorum veritatis, quis iste fugit eos incidunt ipsum. Cum ab numquam natus ipsa quasi repudiandae tempora iure quam earum obcaecati. Laborum, earum recusandae similique et dolorum voluptatibus, ipsa sapiente, vel praesentium eligendi vero quisquam tempora. Reprehenderit, provident veritatis obcaecati praesentium esse eligendi pariatur? Delectus quas consequuntur asperiores neque maxime iusto aperiam fugit illo alias repellat! Soluta, id! Tempora distinctio ex consequatur sint, nisi, odit repudiandae ipsum eum voluptas saepe excepturi, vitae ad dolorum neque culpa dicta doloremque delectus itaque unde?',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);
    }
}
