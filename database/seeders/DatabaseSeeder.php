<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Алексей Петров',  'login' => 'admin',  'email' => 'alexey.petrov@example.com',  'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Ольга Кузнецова', 'login' => 'librarian','email' => 'olga.kuznetsova@example.com','password' => Hash::make('password'), 'role' => 'librarian']);
        $reader = User::create(['name' => 'Анна Смирнова', 'login' => 'reader', 'email' => 'anna.smirnova@example.com', 'password' => Hash::make('password'), 'role' => 'reader']);
        User::create(['name' => 'Илья Волков',    'login' => 'ilya',  'email' => 'ilya.volkov@example.com',    'password' => Hash::make('password'), 'role' => 'reader']);
        User::create(['name' => 'Мария Соколова', 'login' => 'maria', 'email' => 'maria.sokolova@example.com', 'password' => Hash::make('password'), 'role' => 'reader']);
        User::create(['name' => 'Елена Орлова',   'login' => 'elena', 'email' => 'elena.orlova@example.com',   'password' => Hash::make('password'), 'role' => 'reader']);

        $books = [
            ['title'=>'Мастер и Маргарита','author'=>'Михаил Булгаков','genre'=>'Роман','isbn'=>'978-5-17-090630-7','year'=>1967,'cover_path'=>'cover-margarita','total_copies'=>5,'available_copies'=>3,'description'=>'В Москву 1930-х приезжает загадочный Воланд. Пока его свита переворачивает жизнь города, Маргарита ищет способ вернуть Мастера, автора романа о Понтии Пилате. Сатиру и фантастику Булгаков соединяет с историей о любви и свободе выбора.'],
            ['title'=>'Маленький принц','author'=>'Антуан де Сент-Экзюпери','genre'=>'Повесть','isbn'=>'978-5-04-090130-1','year'=>1943,'cover_path'=>'cover-prince','total_copies'=>4,'available_copies'=>2,'description'=>'Философская сказка о мальчике с крошечной планеты, который путешествует по миру и учится видеть сердцем.'],
            ['title'=>'Дюна','author'=>'Фрэнк Герберт','genre'=>'Фантастика','isbn'=>'978-5-17-112345-6','year'=>1965,'cover_path'=>'cover-dune','total_copies'=>3,'available_copies'=>0,'description'=>'Эпическая сага о пустынной планете Арракис, пряности и юном Поле Атрейдесе.'],
            ['title'=>'Гордость и предубеждение','author'=>'Джейн Остин','genre'=>'Роман','isbn'=>'978-5-389-01234-5','year'=>1813,'cover_path'=>'cover-pride','total_copies'=>4,'available_copies'=>2,'description'=>'История Элизабет Беннет и мистера Дарси о преодолении гордости и первых впечатлений.'],
            ['title'=>'451° по Фаренгейту','author'=>'Рэй Брэдбери','genre'=>'Фантастика','isbn'=>'978-5-04-100234-7','year'=>1953,'cover_path'=>'cover-fahrenheit','total_copies'=>2,'available_copies'=>0,'description'=>'Антиутопия о мире, где книги сжигают, а пожарный Гай Монтэг начинает сомневаться в системе.'],
            ['title'=>'Война и мир','author'=>'Лев Толстой','genre'=>'Роман','isbn'=>'978-5-389-12345-8','year'=>1869,'cover_path'=>'cover-warpeace','total_copies'=>6,'available_copies'=>3,'description'=>'Роман-эпопея о русском обществе в эпоху наполеоновских войн.'],
        ];
        foreach ($books as $b) Book::create($b);

        $r1 = Book::where('title','Мастер и Маргарита')->first();
        $r2 = Book::where('title','Маленький принц')->first();
        $r3 = Book::where('title','Война и мир')->first();
        $r4 = Book::where('title','Гордость и предубеждение')->first();
        $ilya = User::where('login','ilya')->first();
        $maria = User::where('login','maria')->first();

        Reservation::create(['order_number'=>'#LB-1048','user_id'=>$reader->id,'book_id'=>$r1->id,'status'=>'new','reserved_at'=>'2025-02-12']);
        Reservation::create(['order_number'=>'#LB-1047','user_id'=>$ilya->id,'book_id'=>$r3->id,'status'=>'new','reserved_at'=>'2025-02-12']);
        Reservation::create(['order_number'=>'#LB-1046','user_id'=>$maria->id,'book_id'=>$r4->id,'status'=>'new','reserved_at'=>'2025-02-11']);
        Reservation::create(['order_number'=>'#LB-1042','user_id'=>$reader->id,'book_id'=>$r2->id,'status'=>'processing','reserved_at'=>'2025-02-10']);
        Reservation::create(['order_number'=>'#LB-1035','user_id'=>$reader->id,'book_id'=>$r3->id,'status'=>'issued','reserved_at'=>'2025-02-06','issued_at'=>'2025-02-06']);
        Reservation::create(['order_number'=>'#LB-1019','user_id'=>$reader->id,'book_id'=>$r4->id,'status'=>'returned','reserved_at'=>'2025-01-21','returned_at'=>'2025-02-04']);
        Reservation::create(['order_number'=>'#LB-1007','user_id'=>$reader->id,'book_id'=>Book::where('title','Дюна')->first()->id,'status'=>'cancelled','reserved_at'=>'2025-01-15']);
    }
}