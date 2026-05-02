<?php
session_start();

// ============================================================
// MOVIES DATA
// ============================================================
$movies = [
    [
        'id' => 1, 'title' => 'Echoes of Eternity',
        'genre' => 'Drama · Sci-Fi', 'duration' => '2h 18m', 'rating' => 'PG-13', 'score' => '8.4',
        'poster' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1400&h=700&fit=crop',
        'synopsis' => 'A breathtaking journey through time and consciousness as one woman unravels the threads of reality to save those she loves. Winner of 5 Academy Awards.',
        'director' => 'Sofia Marchetti', 'cast' => 'Elena Voss, Marco DiLuca, Yuki Tanaka',
        'dates' => ['2025-06-01','2025-06-02','2025-06-03','2025-06-04','2025-06-05'],
        'times' => ['10:00','13:30','16:00','19:30','22:00'],
        'price' => 65000, 'now_showing' => true, 'featured' => true,
        'tag' => 'EDITOR\'S PICK',
    ],
    [
        'id' => 2, 'title' => 'The Iron Veil',
        'genre' => 'Action · Thriller', 'duration' => '2h 05m', 'rating' => 'R', 'score' => '7.9',
        'poster' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1400&h=700&fit=crop',
        'synopsis' => 'An elite operative must infiltrate the world\'s most fortified compound before a rogue faction launches a catastrophic attack on three major cities.',
        'director' => 'James Holden', 'cast' => 'Kyle Briggs, Natasha Romero, Chen Wei',
        'dates' => ['2025-06-01','2025-06-02','2025-06-03','2025-06-06'],
        'times' => ['11:00','14:30','18:00','21:00'],
        'price' => 60000, 'now_showing' => true, 'featured' => false,
        'tag' => 'ACTION',
    ],
    [
        'id' => 3, 'title' => 'Verdant',
        'genre' => 'Adventure · Fantasy', 'duration' => '1h 52m', 'rating' => 'PG', 'score' => '8.1',
        'poster' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=1400&h=700&fit=crop',
        'synopsis' => 'Deep within an ancient forest, a young guardian awakens powers that could either heal the world or tear it apart forever.',
        'director' => 'Amara Osei', 'cast' => 'Lila Green, Owen Park, Fatima Al-Rashid',
        'dates' => ['2025-06-02','2025-06-03','2025-06-04','2025-06-05'],
        'times' => ['09:30','12:00','15:30','19:00'],
        'price' => 55000, 'now_showing' => true, 'featured' => false,
        'tag' => 'FANTASY',
    ],
    [
        'id' => 4, 'title' => 'Hollow Crown',
        'genre' => 'Mystery · Drama', 'duration' => '2h 31m', 'rating' => 'PG-13', 'score' => '9.0',
        'poster' => 'https://images.unsplash.com/photo-1475274047050-1d0c0975c63e?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1475274047050-1d0c0975c63e?w=1400&h=700&fit=crop',
        'synopsis' => 'When the king disappears on the eve of his coronation, a disgraced detective must untangle centuries of royal secrets hidden beneath the palace.',
        'director' => 'Helena Kraft', 'cast' => 'Richard Aldaine, Sophie Laurent, Bjorn Eriksson',
        'dates' => ['2025-06-01','2025-06-02','2025-06-05'],
        'times' => ['12:00','16:00','20:30'],
        'price' => 70000, 'now_showing' => true, 'featured' => false,
        'tag' => 'MYSTERY',
    ],
    [
        'id' => 5, 'title' => 'Solstice',
        'genre' => 'Romance · Drama', 'duration' => '1h 44m', 'rating' => 'PG', 'score' => '7.6',
        'poster' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1400&h=700&fit=crop',
        'synopsis' => 'Two strangers meet under the longest day of the year and find that some connections defy the boundaries of time itself.',
        'director' => 'Pablo Ruiz', 'cast' => 'Isabela Santos, Oliver Fenn',
        'dates' => ['2025-06-08','2025-06-09','2025-06-10'],
        'times' => ['10:30','13:00','17:00','21:30'],
        'price' => 55000, 'now_showing' => false, 'featured' => false,
        'tag' => 'ROMANCE',
    ],
    [
        'id' => 6, 'title' => 'Fracture Point',
        'genre' => 'Horror · Thriller', 'duration' => '1h 59m', 'rating' => 'R', 'score' => '7.3',
        'poster' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1400&h=700&fit=crop',
        'synopsis' => 'When a family moves into their dream home, they discover the walls remember everything — and they want it back.',
        'director' => 'Mika Sato', 'cast' => 'Dana Cross, Luke Harmon, Priya Sen',
        'dates' => ['2025-06-10','2025-06-11','2025-06-12'],
        'times' => ['14:00','18:30','22:30'],
        'price' => 60000, 'now_showing' => false, 'featured' => false,
        'tag' => 'HORROR',
    ],
    [
        'id' => 7, 'title' => 'Ash & Gold',
        'genre' => 'War · History', 'duration' => '2h 47m', 'rating' => 'PG-13', 'score' => '8.7',
        'poster' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1400&h=700&fit=crop',
        'synopsis' => 'The untold story of three brothers fighting on opposite sides of the world\'s most forgotten war — and the woman who searched for them all.',
        'director' => 'Conrad Bell', 'cast' => 'Adrian Cole, Marcus Cole, Victor Cole, Anna Steele',
        'dates' => ['2025-06-12','2025-06-13','2025-06-14'],
        'times' => ['11:30','15:00','19:00'],
        'price' => 65000, 'now_showing' => false, 'featured' => false,
        'tag' => 'WAR',
    ],
    [
        'id' => 8, 'title' => 'Neon Reverie',
        'genre' => 'Sci-Fi · Neo-Noir', 'duration' => '2h 12m', 'rating' => 'R', 'score' => '8.2',
        'poster' => 'https://images.unsplash.com/photo-1551632436-cbf8dd35adfa?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1551632436-cbf8dd35adfa?w=1400&h=700&fit=crop',
        'synopsis' => 'In a rain-soaked city where memories can be bought and sold, a detective uncovers a conspiracy that reaches into the highest towers of power.',
        'director' => 'Ren Nakashima', 'cast' => 'Kai Morita, Zara Obi, Lena Vance',
        'dates' => ['2025-06-01','2025-06-03','2025-06-05'],
        'times' => ['20:00','22:30'],
        'price' => 70000, 'now_showing' => true, 'featured' => false,
        'tag' => 'NEO-NOIR',
    ],
    [
        'id' => 9, 'title' => 'The Last Hymn',
        'genre' => 'Musical · Drama', 'duration' => '2h 01m', 'rating' => 'PG', 'score' => '8.5',
        'poster' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=1400&h=700&fit=crop',
        'synopsis' => 'A legendary composer\'s final symphony must be performed before the hall is torn down — but the music holds a secret no one was meant to hear.',
        'director' => 'Clara Fontaine', 'cast' => 'Thomas Bach, Inés Morales, Gregory Hall',
        'dates' => ['2025-06-02','2025-06-04','2025-06-06'],
        'times' => ['13:00','17:30','21:00'],
        'price' => 65000, 'now_showing' => true, 'featured' => false,
        'tag' => 'MUSICAL',
    ],
    [
        'id' => 10, 'title' => 'Ironclad Dawn',
        'genre' => 'Superhero · Action', 'duration' => '2h 38m', 'rating' => 'PG-13', 'score' => '7.8',
        'poster' => 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=1400&h=700&fit=crop',
        'synopsis' => 'The world\'s last guardian must choose between protecting humanity and destroying the source of all power — including her own.',
        'director' => 'Derek Stone', 'cast' => 'Vanessa Rhodes, Caleb Knight, Simone LaFour',
        'dates' => ['2025-06-15','2025-06-16','2025-06-17','2025-06-18'],
        'times' => ['10:00','14:00','18:00','22:00'],
        'price' => 75000, 'now_showing' => false, 'featured' => false,
        'tag' => 'COMING SOON',
    ],
    [
        'id' => 11, 'title' => 'Mirage',
        'genre' => 'Psychological · Thriller', 'duration' => '1h 56m', 'rating' => 'R', 'score' => '8.0',
        'poster' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?w=1400&h=700&fit=crop',
        'synopsis' => 'A woman wakes up in a desert with no memory — and no one can agree on who she really is.',
        'director' => 'Yara El-Amin', 'cast' => 'Nour Abbas, Felix Strauss, Keiko Ito',
        'dates' => ['2025-06-01','2025-06-02','2025-06-04'],
        'times' => ['11:30','15:00','19:30','23:00'],
        'price' => 60000, 'now_showing' => true, 'featured' => false,
        'tag' => 'THRILLER',
    ],
    [
        'id' => 12, 'title' => 'Seasons of Salt',
        'genre' => 'Drama · Family', 'duration' => '1h 48m', 'rating' => 'PG', 'score' => '8.3',
        'poster' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=400&h=560&fit=crop',
        'banner' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1400&h=700&fit=crop',
        'synopsis' => 'Four generations of women gather at their coastal home for one last summer before it is sold — and discover secrets that bind them forever.',
        'director' => 'Maia Correa', 'cast' => 'Ruth Ashton, Dani Correa, Young-seo Park, Eloise Webb',
        'dates' => ['2025-06-20','2025-06-21','2025-06-22'],
        'times' => ['10:00','13:30','16:30'],
        'price' => 55000, 'now_showing' => false, 'featured' => false,
        'tag' => 'DRAMA',
    ],
];

// ============================================================
// USERS DATA
// ============================================================
$users = [
    ['id' => 1, 'name' => 'Admin Cinema', 'email' => 'admin@cineverse.com', 'password' => 'admin123', 'role' => 'admin'],
    ['id' => 2, 'name' => 'John Doe',      'email' => 'john@example.com',    'password' => 'user123',  'role' => 'customer'],
    ['id' => 3, 'name' => 'Jane Smith',    'email' => 'jane@example.com',    'password' => 'user123',  'role' => 'customer'],
];

// ============================================================
// CINEMAS DATA
// ============================================================
$cinemas = [
    ['name' => 'Cineverse Grand Mall',    'address' => 'Jl. Gatot Subroto No. 1, Jakarta Selatan', 'screens' => '8 Studio · IMAX · Dolby Atmos'],
    ['name' => 'Cineverse Summarecon',    'address' => 'Summarecon Mall Serpong, Tangerang',         'screens' => '6 Studio · 4DX · Recliner'],
    ['name' => 'Cineverse Gandaria',      'address' => 'Gandaria City, Jakarta Selatan',             'screens' => '5 Studio · Dolby Atmos'],
    ['name' => 'Cineverse Braga',         'address' => 'Jl. Braga No. 58, Bandung',                  'screens' => '4 Studio · Classic Experience'],
    ['name' => 'Cineverse Pakuwon',       'address' => 'Pakuwon Mall, Surabaya',                     'screens' => '7 Studio · IMAX · 4DX'],
    ['name' => 'Cineverse Hartono',       'address' => 'Hartono Mall, Yogyakarta',                   'screens' => '4 Studio · Dolby'],
];

// ============================================================
// HELPER FUNCTIONS
// ============================================================
function getMovieById(array $movies, int $id): ?array {
    foreach ($movies as $m) { if ($m['id'] === $id) return $m; }
    return null;
}

function formatRupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function nowShowingMovies(array $movies): array {
    return array_values(array_filter($movies, fn($m) => $m['now_showing']));
}

function comingSoonMovies(array $movies): array {
    return array_values(array_filter($movies, fn($m) => !$m['now_showing']));
}

// ============================================================
// CURRENT USER
// ============================================================
$currentUser = $_SESSION['user'] ?? null;
