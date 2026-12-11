
<?php

// Include reusable functions
require_once 'function.php';
require_once 'function.php';


// Featured courses array
$featuredCourses = [

    [
        "title" => "Web Foundations",

        "description" => "Learn clean HTML structure, semantic tags, and modern CSS layouts.",

        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500",

        "alt" => "Laptop displaying web development code",

        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming Logic",

        "description" => "Build problem-solving habits with variables, loops, and functions.",

        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500",

        "alt" => "Computer screen showing programming code",

        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Creative & Research Skills",

        "description" => "Organize reading lists, take sharper notes, and present ideas clearly.",

        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=500",

        "alt" => "Notebook and writing materials on a desk",

        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Advanced CSS Layouts",

        "description" => "Master responsive designs using advanced Flexbox and CSS Grid.",

        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",

        "alt" => "Person working on a computer",

        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ]

];


// Task 3: Built-in array functions

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<?php include 'header.php'; ?>


<!-- SECTION 1: Featured Learning Tracks -->

<section id="discover" class="panel">

    <h2>Featured Learning Tracks</h2>

    <p class="intro">
        Pick a topic below to start exploring structured notes and hands-on practice.
    </p>

    <div class="card-grid">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="card">

                <img
                    src="<?= htmlspecialchars($course["image"]) ?>"
                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                >

                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                <p><?= htmlspecialchars($course["description"]) ?></p>

                <ul>
                    <li>
                        Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </li>

                    <li>
                        Duration: <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </li>
                </ul>

                <a class="card-link" href="#guides">
                    View notes →
                </a>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<!-- SECTION 2: Beginner Courses using array_filter -->

<section class="panel">

    <h2>Beginner Courses</h2>

    <p class="intro">
        Courses suitable for students who are just starting.
    </p>

    <div class="card-grid">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="card">

                <img
                    src="<?= htmlspecialchars($course["image"]) ?>"
                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                >

                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                <p><?= htmlspecialchars($course["description"]) ?></p>

                <p>
                    Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                </p>

                <p>
                    Duration: <?= htmlspecialchars($course["category"]["Length"]) ?>
                </p>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<!-- SECTION 3: Course at a Glance using array_map -->

<section class="panel">

    <h2>Course at a Glance</h2>

    <p class="intro">
        A quick overview of all available courses and their durations.
    </p>

    <ul class="checklist">

        <?php foreach ($courseSummaries as $summary): ?>

            <li>
                <?= htmlspecialchars($summary) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</section>


<!-- SECTION 4: Total Study Time using array_reduce -->

<section class="panel">

    <h2>Total Study Time</h2>

    <p class="intro">
        The combined duration of all featured courses.
    </p>

    <h3 class="total-time">
        Total study time: <?= formatDuration($totalWeeks) ?>
    </h3>

</section>


<!-- SECTION 5: Audio and Visual Resources -->

<section id="multimedia" class="panel">

    <h2>Audio & Visual Resources</h2>

    <p class="intro">
        Reinforce concepts with guided walkthroughs and audio summaries.
    </p>

    <figure class="media-figure">

        <img
            class="feature-img"
            src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
            alt="Students collaborating with laptops at a study table"
        >

        <figcaption>
            Collaborative study sessions make breaking down tough topics easier.
        </figcaption>

    </figure>

    <div class="media-stack">

        <article class="media-box">

            <h3>Introductory Video Lesson</h3>

            <video controls preload="metadata">

                <source
                    src="https://www.w3schools.com/html/mov_bbb.mp4"
                    type="video/mp4"
                >

                Your browser does not support the HTML5 video tag.

            </video>

        </article>


        <article class="media-box">

            <h3>Podcast / Audio Study Note</h3>

            <audio controls preload="metadata">

                <source
                    src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                    type="audio/mpeg"
                >

                Your browser does not support the HTML5 audio tag.

            </audio>

        </article>

    </div>

</section>


<!-- SECTION 6: Quick Study Checklist -->

<section id="guides" class="panel">

    <h2>Quick Study Checklist</h2>

    <ol class="checklist">

        <li>
            Review the topic overview and key definitions.
        </li>

        <li>
            Watch or listen to the media summary for that module.
        </li>

        <li>
            Complete one small practice task without looking at notes first.
        </li>

    </ol>

</section>


<?php include 'footer.php'; ?>
