
<?php
require_once 'functions.php';
require_once 'functions.php';

// Course details
$featuredCourses = [
    [
        "title" => "HTML Learning",
        "description" => "Learn the basics of web development.",
        "image" => "💻",
        "alt" => "Computer representing HTML learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks",
            "Type" => "Web Development"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "CSS Learning",
        "description" => "Make your websites beautiful.",
        "image" => "🎀",
        "alt" => "Pink ribbon representing CSS design",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks",
            "Type" => "Web Design"
        ],
        "link" => "https://www.w3schools.com/css/"
    ],
    [
        "title" => "Online Learning",
        "description" => "Discover new subjects and skills.",
        "image" => "🧠",
        "alt" => "Brain representing online learning",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks",
            "Type" => "Education"
        ],
        "link" => "https://www.khanacademy.org/"
    ]
];

// Using reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest | My Little Study World</title>
    <link rel="stylesheet" href="Workshop1.css">
</head>
<body>

    <div class="page-decoration deco-one">✿</div>
    <div class="page-decoration deco-two">♡</div>
    <div class="page-decoration deco-three">✧</div>
    <div class="page-decoration deco-four">🌷</div>

    <!-- Header -->
    <header id="home">
        <div class="logo">StudyNest <span>♡</span></div>
        <p>Your little corner of happiness and productivity</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#planner">My Planner</a>
            <a href="#timer">Focus Timer</a>
            <a href="#resources">Resources</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main>

        <!-- Welcome -->
        <section class="welcome">
            <div class="welcome-text">
                <p class="small-heading">✿ YOUR LITTLE STUDY WORLD ✿</p>
                <h1>Make today a <span>beautiful</span> day!</h1>
                <p>
                    A little progress every day adds up to big results.
                    Grab your favourite drink and let's study together!
                </p>
                <a href="#planner" class="main-button">Start Studying ♡</a>
            </div>

            <div class="welcome-art">
                <div class="flower-circle">🌷</div>
                <span>୨୧</span>
                <p>dream • plan • achieve</p>
            </div>
        </section>

        <!-- Date and Greeting -->
        <div class="greeting">
            <div>
                <p class="small-heading">A FRESH NEW DAY ✨</p>
                <h2>Hello, little scholar! 💗</h2>
                <p id="todayDate">Your day starts here.</p>
            </div>
            <div class="weather-icon">☁️🌸</div>
        </div>

        <!-- Dashboard -->
        <div class="dashboard">

            <!-- To Do List -->
            <section class="todo-card" id="planner">
                <div class="section-title">
                    <div>
                        <p class="small-heading">LET'S GET THINGS DONE</p>
                        <h2>My To-Do List 📝</h2>
                    </div>
                    <span class="title-icon">🎀</span>
                </div>

                <div class="task-input">
                    <input type="text" id="taskInput"
                           placeholder="Write a little task...">
                    <button id="addTask">+ Add</button>
                </div>

                <ul id="taskList"></ul>

                <div class="task-progress">
                    <div class="progress-text">
                        <span>Today's progress</span>
                        <span id="progressText">0% completed</span>
                    </div>
                    <div class="progress-bar">
                        <div id="progressFill"></div>
                    </div>
                </div>
            </section>

            <!-- Pomodoro Timer -->
            <section class="timer-card" id="timer">
                <p class="small-heading">FOCUS ON YOUR DREAMS</p>
                <h2>Study Timer ⏰</h2>

                <div class="timer-circle">
                    <div>
                        <span id="timerDisplay">25:00</span>
                        <p id="timerLabel">Time to focus!</p>
                    </div>
                </div>

                <div class="timer-modes">
                    <button id="focusMode" class="active-mode">Study</button>
                    <button id="breakMode">Break</button>
                </div>

                <div class="timer-buttons">
                    <button id="startTimer">Start ♡</button>
                    <button id="resetTimer">Reset ↻</button>
                </div>

                <p class="timer-note">Little steps, big dreams! 🌷</p>
            </section>

            <!-- Daily Goals -->
            <section class="goal-card">
                <p class="small-heading">YOUR DAILY REMINDER</p>
                <h2>Today's Goals 🌸</h2>

                <div class="goal-item">
                    <span>📖</span>
                    <p>Learn something new</p>
                </div>
                <div class="goal-item">
                    <span>💻</span>
                    <p>Practice coding</p>
                </div>
                <div class="goal-item">
                    <span>🧋</span>
                    <p>Take care of yourself</p>
                </div>
                <div class="goal-item">
                    <span>🌙</span>
                    <p>Get enough rest</p>
                </div>

                <div class="daily-quote">
                    "You are capable of amazing things."
                    <span>— Believe in yourself ♡</span>
                </div>
            </section>

        </div>

        <!-- Study Inspiration -->
        <section class="inspiration">
            <div>
                <p class="small-heading">A LITTLE REMINDER</p>
                <h2>Romanticize your study life! 🦢</h2>
                <p>
                    Light a candle, organize your desk, play some
                    relaxing music and enjoy the little moments.
                </p>
            </div>
            <div class="inspiration-art">🧸🌷📚</div>
        </section>

        <!-- Resources -->
        <section id="resources">
            <p class="small-heading">LEARN SOMETHING BEAUTIFUL</p>
            <h2>My Study Resources 📚</h2>

            <div class="resource-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article>
                        <div role="img" aria-label="<?= $course["alt"] ?>">
                            <?= $course["image"] ?>
                        </div>

                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Type"] ?></span>

                        <a href="<?= $course["link"] ?>"
                           target="_blank">Explore →</a>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Beginner Courses -->
        <section>
            <p class="small-heading">START FROM THE BASICS 🌷</p>
            <h2>Beginner Courses 💗</h2>

            <div class="resource-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article>
                        <div role="img" aria-label="<?= $course["alt"] ?>">
                            <?= $course["image"] ?>
                        </div>

                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?></span>

                        <a href="<?= $course["link"] ?>"
                           target="_blank">Explore →</a>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Course at a glance -->
        <section>
            <p class="small-heading">YOUR LEARNING JOURNEY ✨</p>
            <h2>Courses at a Glance 📚</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>

            <p>
                Total study time: <?= formatDuration($totalWeeks) ?>
            </p>
        </section>

        <!-- Media -->
        <section class="media-section">
            <p class="small-heading">STUDY WITH A LITTLE MUSIC</p>
            <h2>My Cozy Study Corner 🎧</h2>

            <div class="media-box">
                <div class="music-art">🎧</div>
                <div>
                    <h3>Soft Lofi Study Music</h3>
                    <p>Put on your headphones and enjoy a peaceful study session.</p>
                    <a href="https://www.youtube.com/@LofiGirl/live"
                       target="_blank" class="music-button">
                        Listen to Lofi ♡
                    </a>
                </div>
            </div>

            <h3>🎬 Learning Video</h3>
            <video controls width="400">
                <source src="https://www.w3schools.com/html/mov_bbb.mp4"
                        type="video/mp4">
                Your browser does not support video.
            </video>
        </section>

        <!-- Footer -->
        <section class="contact-section" id="contact">
            <h2>Stay Sweet, Keep Growing! 💗</h2>
            <p>Every small effort brings you closer to your dreams.</p>
            <p>Made with ♡ by StudyNest</p>
        </section>

    </main>

    <footer>
        <p>© 2026 StudyNest | Made with love and little dreams 🌷</p>
    </footer>

    <!-- JavaScript -->
    <script>
        // Show today's date
        const today = new Date();

        document.getElementById("todayDate").textContent =
            today.toLocaleDateString("en-US", {
                weekday: "long",
                year: "numeric",
                month: "long",
                day: "numeric"
            });

        // To-Do List
        let tasks = JSON.parse(localStorage.getItem("studyTasks")) || [];

        const taskInput = document.getElementById("taskInput");
        const taskList = document.getElementById("taskList");

        function saveTasks() {
            localStorage.setItem("studyTasks", JSON.stringify(tasks));
        }

        function showTasks() {
            taskList.innerHTML = "";

            tasks.forEach((task, index) => {
                const li = document.createElement("li");
                li.className = task.completed ? "completed" : "";

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.checked = task.completed;

                checkbox.addEventListener("change", function() {
                    tasks[index].completed = checkbox.checked;
                    saveTasks();
                    showTasks();
                });

                const span = document.createElement("span");
                span.textContent = task.text;

                const deleteBtn = document.createElement("button");
                deleteBtn.textContent = "×";
                deleteBtn.className = "delete-task";

                deleteBtn.addEventListener("click", function() {
                    tasks.splice(index, 1);
                    saveTasks();
                    showTasks();
                });

                li.appendChild(checkbox);
                li.appendChild(span);
                li.appendChild(deleteBtn);

                taskList.appendChild(li);
            });

            updateProgress();
        }

        function addNewTask() {
            const text = taskInput.value.trim();

            if (text === "") {
                alert("Please write a task first! 🌷");
                return;
            }

            tasks.push({
                text: text,
                completed: false
            });

            taskInput.value = "";
            saveTasks();
            showTasks();
        }

        document.getElementById("addTask")
            .addEventListener("click", addNewTask);

        taskInput.addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                addNewTask();
            }
        });

        function updateProgress() {
            const completed = tasks.filter(task => task.completed).length;
            const percentage = tasks.length === 0
                ? 0
                : Math.round((completed / tasks.length) * 100);

            document.getElementById("progressText").textContent =
                percentage + "% completed";

            document.getElementById("progressFill").style.width =
                percentage + "%";
        }

        showTasks();

        // Pomodoro Timer
        let timeLeft = 25 * 60;
        let timerInterval = null;
        let isRunning = false;
        let currentMode = "study";

        const timerDisplay = document.getElementById("timerDisplay");
        const timerLabel = document.getElementById("timerLabel");
        const startButton = document.getElementById("startTimer");

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;

            timerDisplay.textContent =
                String(minutes).padStart(2, "0") + ":" +
                String(seconds).padStart(2, "0");
        }

        function stopTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
            isRunning = false;
            startButton.textContent = "Start ♡";
        }

        function startTimerFunction() {
            if (isRunning) {
                stopTimer();
                startButton.textContent = "Continue ♡";
                return;
            }

            isRunning = true;
            startButton.textContent = "Pause";

            timerInterval = setInterval(function() {
                timeLeft--;
                updateTimer();

                if (timeLeft <= 0) {
                    stopTimer();
                    timerLabel.textContent = "Time is up! 🌷";
                    alert(currentMode === "study"
                        ? "Amazing work! Time for a break! 💗"
                        : "Break is over! Let's study! 📚");
                }
            }, 1000);
        }

        function changeMode(mode) {
            stopTimer();
            currentMode = mode;

            if (mode === "study") {
                timeLeft = 25 * 60;
                timerLabel.textContent = "Time to focus!";
                document.getElementById("focusMode")
                    .classList.add("active-mode");
                document.getElementById("breakMode")
                    .classList.remove("active-mode");
            } else {
                timeLeft = 5 * 60;
                timerLabel.textContent = "Take a little rest!";
                document.getElementById("breakMode")
                    .classList.add("active-mode");
                document.getElementById("focusMode")
                    .classList.remove("active-mode");
            }

            updateTimer();
        }

        startButton.addEventListener("click", startTimerFunction);

        document.getElementById("resetTimer")
            .addEventListener("click", function() {
                changeMode(currentMode);
            });

        document.getElementById("focusMode")
            .addEventListener("click", function() {
                changeMode("study");
            });

        document.getElementById("breakMode")
            .addEventListener("click", function() {
                changeMode("break");
            });

        updateTimer();
    </script>

</body>
</html>
