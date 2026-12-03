<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        // [name, email, phone, joined_date] — email and phone may be empty
        $members = [
            ['Sok Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678', '2026-09-15'],
            ['Chan Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908', '2026-09-15'],
            ['Kim Lida', null, '088 765 432', '2026-10-02'],
            ['Heng Rithy', 'rithy.heng@student.rupp.edu.kh', null, '2026-10-10'],
            ['Ly Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320', '2026-10-21'],
            ['Chea Visal', 'visal.chea@student.rupp.edu.kh', '010 882 114', '2026-10-22'],
            ['Meas Sreyneang', 'sreyneang.meas@student.rupp.edu.kh', '093 410 276', '2026-10-23'],
            ['Pich Sovann', 'sovann.pich@student.rupp.edu.kh', '011 903 557', '2026-10-25'],
            ['Nhem Chanthy', null, '070 318 640', '2026-10-28'],
            ['Seng Panha', 'panha.seng@student.rupp.edu.kh', '015 662 093', '2026-11-01'],
            ['Touch Kanha', 'kanha.touch@student.rupp.edu.kh', '096 774 215', '2026-11-03'],
            ['Vann Pisey', 'pisey.vann@student.rupp.edu.kh', null, '2026-11-05'],
            ['Chhay Rotha', 'rotha.chhay@student.rupp.edu.kh', '012 559 801', '2026-11-08'],
            ['Keo Sokunthea', 'sokunthea.keo@student.rupp.edu.kh', '017 230 448', '2026-11-10'],
            ['Long Vibol', null, '089 145 672', '2026-11-12'],
            ['Mao Sreypov', 'sreypov.mao@student.rupp.edu.kh', '092 667 310', '2026-11-15'],
            ['Ouk Ratanak', 'ratanak.ouk@student.rupp.edu.kh', '078 402 936', '2026-11-18'],
            ['Phan Davy', 'davy.phan@student.rupp.edu.kh', '061 538 207', '2026-11-20'],
            ['Sam Bunthoeun', 'bunthoeun.sam@student.rupp.edu.kh', '085 913 004', '2026-11-24'],
            ['Yim Leakhena', 'leakhena.yim@student.rupp.edu.kh', '098 276 551', '2026-11-27'],
        ];

        foreach ($members as $i => [$name, $email, $phone, $joined]) {
            Member::create([
                'member_code' => 'MEM-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'joined_date' => $joined,
            ]);
        }
    }
}
