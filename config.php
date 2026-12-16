<?php
// Все названия: [русское, узбекское]
$lectures = [];
for ($i = 1; $i <= 12; $i++) $lectures[$i] = ["Тема $i", "$i-mavzu"];
$lectures[13] = ['Многоуровневые и интеллектуальные системы управления', 'Koʻp darajali va intellektual boshqaruv tizimlari'];
$lectures[14] = ['Конструирование мехатронных модулей', 'Mexatron modullarni konstruksiyalash'];
$lectures[15] = ['Разработка математических моделей для анализа надежности и долговечности', 'Ishonchlilik va chidamlilikni tahlil qilish uchun matematik modellarni ishlab chiqish'];

return [
    'subject'  => ['Основы мехатроники', 'Mexatronika asoslari'],
    'sections' => [
        'lectures' => ['Лекции', 'Maʼruzalar'],
        'practice' => ['Практические работы', 'Amaliy ishlar'],
        'labs'     => ['Лабораторные работы', 'Laboratoriya ishlari'],
    ],
    'topics'   => ['lectures' => $lectures, 'practice' => [], 'labs' => []],
];
