<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // [isbn, title, author, category, year, copies, shelf]
        $books = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 3, 'A-01'],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 2, 'A-01'],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 0, 'A-02'],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'Russell C. Hibbeler', 'Engineering', 2016, 4, 'B-01'],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 5, 'C-01'],
            ['978-9-99-635712-4', 'Tum Teav', 'Preah Botumthera Som', 'Khmer Literature', 2005, 6, 'D-01'],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 0, 'E-01'],
            ['978-0-13-595705-9', 'The Pragmatic Programmer', 'David Thomas, Andrew Hunt', 'Computer Science', 2019, 4, 'A-02'],
            ['978-0-201-63361-0', 'Design Patterns', 'Erich Gamma', 'Computer Science', 1994, 2, 'A-03'],
            ['978-0-07-802215-9', 'Database System Concepts', 'Abraham Silberschatz', 'Computer Science', 2019, 3, 'A-03'],
            ['978-0-13-668155-7', 'Computer Networking: A Top-Down Approach', 'James F. Kurose', 'Computer Science', 2020, 2, 'A-04'],
            ['978-1-119-32091-3', 'Operating System Concepts', 'Abraham Silberschatz', 'Computer Science', 2018, 1, 'A-04'],
            ['978-1-0981-5326-9', 'Laravel: Up & Running', 'Matt Stauffer', 'Computer Science', 2023, 3, 'A-05'],
            ['978-1-59327-950-9', 'Eloquent JavaScript', 'Marijn Haverbeke', 'Computer Science', 2018, 2, 'A-05'],
            ['978-0-13-475759-9', 'Refactoring', 'Martin Fowler', 'Computer Science', 2018, 0, 'A-06'],
            ['978-0-07-802822-9', 'Fundamentals of Electric Circuits', 'Charles K. Alexander', 'Engineering', 2016, 3, 'B-02'],
            ['978-0-07-339827-3', 'Fluid Mechanics', 'Frank M. White', 'Engineering', 2015, 2, 'B-02'],
            ['978-1-259-82267-4', 'Thermodynamics: An Engineering Approach', 'Yunus A. Cengel', 'Engineering', 2018, 1, 'B-03'],
            ['978-0-13-431965-0', 'Mechanics of Materials', 'Russell C. Hibbeler', 'Engineering', 2017, 3, 'B-03'],
            ['978-0-321-98238-4', 'Linear Algebra and Its Applications', 'David C. Lay', 'Mathematics', 2015, 4, 'C-01'],
            ['978-1-259-67651-2', 'Discrete Mathematics and Its Applications', 'Kenneth H. Rosen', 'Mathematics', 2018, 3, 'C-02'],
            ['978-0-321-62911-1', 'Probability and Statistics for Engineers', 'Ronald E. Walpole', 'Mathematics', 2016, 2, 'C-02'],
            ['978-0-470-45836-5', 'Advanced Engineering Mathematics', 'Erwin Kreyszig', 'Mathematics', 2011, 0, 'C-03'],
            ['978-9-99-635713-1', 'Kolab Pailin', 'Nhok Them', 'Khmer Literature', 2010, 4, 'D-01'],
            ['978-9-99-635714-8', 'Sophat', 'Rim Kin', 'Khmer Literature', 2008, 3, 'D-02'],
            ['978-9-99-635715-5', 'Phka Srapon', 'Nou Hach', 'Khmer Literature', 2012, 2, 'D-02'],
            ['978-1-108-45765-1', 'English Grammar in Use', 'Raymond Murphy', 'English', 2019, 5, 'E-01'],
            ['978-1-009-27510-4', 'Cambridge IELTS 18', 'Cambridge University Press', 'English', 2023, 3, 'E-02'],
            ['978-0-671-74190-4', 'Word Power Made Easy', 'Norman Lewis', 'English', 2014, 2, 'E-02'],
            ['978-0-13-449416-6', 'Clean Architecture', 'Robert C. Martin', 'Computer Science', 2017, 2, 'A-06'],
        ];

        foreach ($books as [$isbn, $title, $author, $category, $year, $copies, $shelf]) {
            Book::create([
                'isbn' => $isbn,
                'title' => $title,
                'author' => $author,
                'category' => $category,
                'published_year' => $year,
                'copies_available' => $copies,
                'shelf' => $shelf,
            ]);
        }
    }
}
