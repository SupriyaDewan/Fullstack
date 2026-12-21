
<?php

$featuredCourses = [

    [
        "title" => "Programming",
        "description" => "Learn HTML, CSS, JavaScript and programming fundamentals.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800",
        "alt" => "Programming on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Science",
        "description" => "Discover science, experiments and modern technology.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800",
        "alt" => "Science laboratory",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical knowledge and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=800",
        "alt" => "Books and study materials",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>

        <div class="logo">
            <h1>Learn<span>Hub</span></h1>
            <p>Your learning journey starts here</p>
        </div>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>

    </header>


    <!-- HERO SECTION -->
    <main>

        <section id="home" class="hero">

            <div class="hero-text">

                <p class="welcome">WELCOME TO LEARNHUB</p>

                <h2>Start Your Learning Journey Today!</h2>

                <p>
                    Learn new skills, explore educational resources
                    and improve your knowledge with LearnHub.
                </p>

                <a href="#courses" class="btn">Explore Courses</a>

            </div>

            <div class="hero-image">

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800"
                        alt="Student studying with books and notes">

                    <figcaption>Learning opens new opportunities.</figcaption>
                </figure>

            </div>

        </section>


        <!-- COURSES SECTION -->
        <section id="courses" class="courses">

            <div class="section-heading">

                <p>EXPLORE AND LEARN</p>

                <h2>Our Learning Categories</h2>

                <span>Discover new subjects and develop useful skills.</span>

            </div>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= $course["image"] ?>"
                            alt="<?= $course["alt"] ?>">

                        <div class="course-info">

                            <h3><?= $course["title"] ?></h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <p>
                                Level: <?= $course["category"]["Level"] ?>
                            </p>

                            <p>
                                Duration: <?= $course["category"]["Length"] ?>
                            </p>

                            <a href="https://www.w3schools.com/">
                                Learn More
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- MAIN CONTENT AND SIDEBAR -->
        <div class="content-layout">

            <div class="main-content">

                <!-- RESOURCES -->
                <section id="resources" class="resources">

                    <div class="section-heading">

                        <p>LEARN MORE</p>

                        <h2>Study Resources</h2>

                        <span>Useful resources to support your learning.</span>

                    </div>


                    <article class="resource-item">

                        <div class="resource-icon">📘</div>

                        <div>
                            <h3>HTML and CSS Notes</h3>

                            <p>
                                Learn the basics of website development
                                using HTML and CSS.
                            </p>

                            <a href="https://www.w3schools.com/html/">Read More</a>
                        </div>

                    </article>


                    <article class="resource-item">

                        <div class="resource-icon">💻</div>

                        <div>
                            <h3>Programming Tutorials</h3>

                            <p>
                                Improve your programming knowledge
                                with practical tutorials.
                            </p>

                            <a href="https://www.w3schools.com/">Read More</a>
                        </div>

                    </article>


                    <article class="resource-item">

                        <div class="resource-icon">🎓</div>

                        <div>
                            <h3>Online Learning</h3>

                            <p>
                                Access free educational courses
                                and learning materials.
                            </p>

                            <a href="https://www.khanacademy.org/">Read More</a>
                        </div>

                    </article>

                </section>


                <!-- STUDY TIPS -->
                <section class="study-tips">

                    <h2>Useful Study Tips</h2>

                    <ul>
                        <li>Study every day.</li>
                        <li>Take regular breaks.</li>
                        <li>Make short and clear notes.</li>
                        <li>Practice what you learn.</li>
                        <li>Set daily learning goals.</li>
                    </ul>

                </section>


                <!-- MEDIA SECTION -->
                <section id="media" class="media-section">

                    <div class="section-heading">

                        <p>LEARN WITH MULTIMEDIA</p>

                        <h2>Educational Media</h2>

                        <span>Use videos and audio to improve your learning experience.</span>

                    </div>


                    <div class="media-card">

                        <h3>Educational Video</h3>

                        <p>Watch this video as an example of multimedia content.</p>

                        <video controls width="100%">

                            <source
                                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">

                            Your browser does not support video.

                        </video>

                    </div>


                    <div class="media-card">

                        <h3>Educational Audio</h3>

                        <p>Listen to this audio example.</p>

                        <audio controls>

                            <source
                                src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">

                            Your browser does not support audio.

                        </audio>

                    </div>

                </section>

            </div>


            <!-- SIDEBAR -->
            <aside class="sidebar">

                <div class="sidebar-box">

                    <h2>Latest Announcements</h2>

                    <article>
                        <h3>New Resources</h3>
                        <p>New programming resources are now available.</p>
                    </article>

                    <article>
                        <h3>Upcoming Workshop</h3>
                        <p>A study skills workshop is coming soon.</p>
                    </article>

                    <article>
                        <h3>New Materials</h3>
                        <p>New online learning materials have been added.</p>
                    </article>

                </div>


                <div class="sidebar-box">

                    <h2>Quick Study Tips</h2>

                    <ul>
                        <li>Stay organized.</li>
                        <li>Avoid distractions.</li>
                        <li>Practice regularly.</li>
                        <li>Review your notes.</li>
                        <li>Take enough breaks.</li>
                    </ul>

                </div>


                <div class="sidebar-box quote">

                    <h2>Learning Quote</h2>

                    <p>
                        "Education is the most powerful weapon
                        which you can use to change the world."
                    </p>

                    <span>— Nelson Mandela</span>

                </div>

            </aside>

        </div>


        <!-- ABOUT SECTION -->
        <section id="about" class="courses">

            <div class="section-heading">

                <p>ABOUT US</p>

                <h2>About LearnHub</h2>

                <span>
                    LearnHub is a student learning platform that provides
                    educational resources, tutorials and study materials
                    to help students improve their knowledge and skills.
                </span>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <h2>Learn<span>Hub</span></h2>

        <p>Your learning journey starts here.</p>

        <div class="footer-links">

            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>

        </div>

        <p class="copyright">
            &copy; 2026 LearnHub.
            Created for 5CS045 Full Stack Web Development.
        </p>

    </footer>

</body>
</html>


