
<?php
require_once 'functions.php';
require_once 'functions.php';

$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create beautiful websites.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code displayed on a computer",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your problem-solving and mathematical skills.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600",
        "alt" => "Mathematical formulas written on a board",
        "category" => [
            "Name" => "Science",
            "Level" => "Intermediate",
            "Length" => 5
        ]
    ],
    [
        "title" => "English Learning",
        "description" => "Develop your grammar, vocabulary, reading and writing skills.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=600",
        "alt" => "Notebook and pen for writing and learning",
        "category" => [
            "Name" => "Language",
            "Level" => "Beginner",
            "Length" => 4
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Explore computer systems and programming concepts.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?w=600",
        "alt" => "Computer hardware and technology",
        "category" => [
            "Name" => "Technology",
            "Level" => "Advanced",
            "Length" => 4
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="logo">
            <span>LearnHub</span>
        </div>

        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main id="home">

        <section class="hero">
            <div class="hero-content">
                <p class="tagline">YOUR GATEWAY TO KNOWLEDGE</p>
                <h1>Learn Today,<br>Lead Tomorrow.</h1>
                <p>
                    Explore quality learning materials, online courses,
                    tutorials and educational resources to improve
                    your knowledge and skills.
                </p>
                <a href="#courses" class="btn">Explore Courses →</a>
            </div>

            <div class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=800"
                    alt="Student studying with books and a laptop">
            </div>
        </section>

        <div class="page-layout">

            <div class="main-content">

                <section id="courses" class="section">
                    <div class="section-heading">
                        <p class="tagline">START LEARNING</p>
                        <h2>Popular Courses</h2>
                        <p>Discover subjects that help you build your future.</p>
                    </div>

                    <div class="course-grid">

                        <?php foreach ($courses as $course): ?>

                            <article class="course-card">
                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>">

                                <div class="card-content">
                                    <span class="category">
                                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                                    </span>

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                    <p>
                                        <?= htmlspecialchars($course["description"]) ?>
                                    </p>

                                    <p>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                        ·
                                        <?= formatDuration($course["category"]["Length"]) ?>
                                    </p>

                                    <a href="#resources">Explore Course →</a>
                                </div>
                            </article>

                        <?php endforeach; ?>

                    </div>
                </section>

                <section class="section">
                    <div class="section-heading">
                        <p class="tagline">YOUR LEARNING PROGRESS</p>
                        <h2>Course Overview</h2>
                    </div>

                    <div class="sidebar-card">
                        <h3>Total Learning Duration</h3>
                        <p>
                            You can complete all our courses in
                            <strong><?= $totalWeeks ?> weeks.</strong>
                        </p>
                    </div>

                    <div class="resource-list">

                        <article class="resource-item">
                            <div>
                               
<h3>Course Summaries</h3>

<ul>
    <?php foreach ($courseSummaries as $summary): ?>
        <li><?= htmlspecialchars($summary) ?></li>
    <?php endforeach; ?>
</ul>


                            </div>
                        </article>

                        <article class="resource-item">
                            <div>
                                <h3>Beginner Courses</h3>

                                <?php foreach ($beginnerCourses as $course): ?>
                                    <p>
                                        <?= htmlspecialchars($course["title"]) ?>
                                        -
                                        <?= formatDuration($course["category"]["Length"]) ?>
                                    </p>
                                <?php endforeach; ?>

                            </div>
                        </article>

                    </div>
                </section>

                <section id="resources" class="section resources">
                    <div class="section-heading">
                        <p class="tagline">LEARN SOMETHING NEW</p>
                        <h2>Learning Resources</h2>
                    </div>

                    <div class="resource-list">

                        <article class="resource-item">
                            <span class="resource-icon"></span>
                            <div>
                                <h3>HTML Study Notes</h3>
                                <p>Learn the basics of HTML and webpage structure.</p>
                                <a href="https://developer.mozilla.org/en-US/docs/Web/HTML"
                                   target="_blank">Read Documentation →</a>
                            </div>
                        </article>

                        <article class="resource-item">
                            <span class="resource-icon">🎨</span>
                            <div>
                                <h3>CSS Learning Guide</h3>
                                <p>Understand styling, layouts, Flexbox and Grid.</p>
                                <a href="https://developer.mozilla.org/en-US/docs/Web/CSS"
                                   target="_blank">Read Documentation →</a>
                            </div>
                        </article>

                        <article class="resource-item">
                            <span class="resource-icon"></span>
                            <div>
                                <h3>Programming Practice</h3>
                                <p>Practice programming and develop logical thinking.</p>
                                <a href="https://www.freecodecamp.org/"
                                   target="_blank">Start Practicing →</a>
                            </div>
                        </article>

                    </div>
                </section>

                <section class="section featured">
                    <div class="section-heading">
                        <p class="tagline">STUDY INSPIRATION</p>
                        <h2>Make Learning a Habit</h2>
                    </div>

                    <figure>
                        <img
                            src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=1000"
                            alt="Organized books on a library bookshelf">

                        <figcaption>
                            Reading every day helps you gain knowledge,
                            improve concentration and develop new ideas.
                        </figcaption>
                    </figure>
                </section>

                <section id="tutorials" class="section">
                    <div class="section-heading">
                        <p class="tagline">WATCH AND LISTEN</p>
                        <h2>Multimedia Learning</h2>
                    </div>

                    <div class="media-grid">

                        <article class="media-card">
                            <h3>Study Skills Video</h3>
                            <p>Watch a video lesson about effective study habits.</p>

                            <video controls width="100%">
                                <source src="17004830_1920_1080_24fps.mp4"
                                        type="video/mp4">
                                Your browser does not support video.
                            </video>
                        </article>

                        <article class="media-card">
                            <h3>Focus Audio Lesson</h3>
                            <p>Listen to an educational audio lesson.</p>

                            <audio controls>
                                <source src="mixkit-arcade-retro-game-over-213.wav"
                                        type="audio/wav">
                                Your browser does not support audio.
                            </audio>
                        </article>

                    </div>
                </section>

                <section id="about" class="section about">
                    <h2>About LearnHub</h2>
                    <p>
                        LearnHub is a student-focused learning resource
                        platform designed to make education accessible
                        and enjoyable. Our goal is to help students
                        discover useful educational materials, improve
                        their skills and develop a lifelong learning habit.
                    </p>
                </section>

            </div>

            <aside class="sidebar">

                <div class="sidebar-card welcome">
                    <h3>Welcome Students!</h3>
                    <p>
                        Your learning journey starts here.
                        Explore resources and keep improving every day.
                    </p>
                </div>

                <div class="sidebar-card">
                    <h3>Announcements</h3>

                    <div class="announcement">
                        <strong>New Courses Available</strong>
                        <p>Explore our new web development learning materials.</p>
                    </div>

                    <div class="announcement">
                        <strong>Study Challenge</strong>
                        <p>Try studying for at least 30 minutes every day.</p>
                    </div>

                    <div class="announcement">
                        <strong>Learning Resources</strong>
                        <p>New study notes and tutorials are available.</p>
                    </div>
                </div>

                <div class="sidebar-card">
                    <h3> Study Tips</h3>
                    <ul>
                        <li>Set daily learning goals.</li>
                        <li>Take regular short breaks.</li>
                        <li>Practice what you learn.</li>
                        <li>Review your notes regularly.</li>
                        <li>Avoid distractions while studying.</li>
                    </ul>
                </div>

                <div class="sidebar-card quote">
                    <h3>Daily Motivation</h3>
                    <p>
                        "The beautiful thing about learning is that
                        nobody can take it away from you."
                    </p>
                    <strong>– B.B. King</strong>
                </div>

            </aside>

        </div>

    </main>

    <footer class="footer">
        <h2>LearnHub</h2>
        <p>Empowering Students Through Knowledge and Learning.</p>

        <div class="footer-links">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#about">About</a>
        </div>

        <p class="copyright">
            2026 LearnHub. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
