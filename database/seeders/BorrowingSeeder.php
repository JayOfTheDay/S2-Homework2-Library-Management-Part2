<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $book = fn (string $isbn) => Book::where('isbn', $isbn)->value('book_id');
        $member = fn (string $code) => Member::where('member_code', $code)->value('member_id');

        // [book isbn, member code, borrow_date, due_date, return_date (null = still on loan)]
        $borrowings = [
            ['978-0-262-03384-8', 'MEM-0001', '2026-09-20', '2026-10-04', '2026-10-02'],
            ['978-0-262-03384-8', 'MEM-0002', '2026-11-20', '2026-12-04', null],
            ['978-0-262-03384-8', 'MEM-0005', '2026-11-25', '2026-12-09', null],
            ['978-0-13-468599-1', 'MEM-0001', '2026-10-05', '2026-10-19', '2026-10-18'],
            ['978-0-13-468599-1', 'MEM-0004', '2026-11-28', '2026-12-12', null],
            ['978-0-19-431251-3', 'MEM-0003', '2026-11-10', '2026-11-24', null],
            ['978-0-19-431251-3', 'MEM-0007', '2026-11-15', '2026-11-29', null],
            ['978-1-118-96059-2', 'MEM-0006', '2026-10-25', '2026-11-08', '2026-11-06'],
            ['978-0-07-338309-4', 'MEM-0008', '2026-11-02', '2026-11-16', '2026-11-20'],
            ['978-0-13-475759-9', 'MEM-0010', '2026-11-18', '2026-12-02', null],
            ['978-0-470-45836-5', 'MEM-0013', '2026-11-22', '2026-12-06', null],
            ['978-9-99-635712-4', 'MEM-0011', '2026-11-05', '2026-11-19', '2026-11-19'],
            ['978-1-108-45765-1', 'MEM-0016', '2026-11-26', '2026-12-10', null],
            ['978-1-0981-5326-9', 'MEM-0002', '2026-11-30', '2026-12-14', null],
        ];

        foreach ($borrowings as [$isbn, $code, $borrowed, $due, $returned]) {
            Borrowing::create([
                'book_id' => $book($isbn),
                'member_id' => $member($code),
                'borrow_date' => $borrowed,
                'due_date' => $due,
                'return_date' => $returned,
            ]);
        }
    }
}
