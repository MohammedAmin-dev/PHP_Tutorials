<!-- index.php - home page (pure HTML, no PHP code yet). -->
<!-- ማስታወሻ: ይህ የመነሻ ገጽ ነው። -->
<!-- [NOTE] The exam paper asks for a navigation bar: Home | Register | Login. Compare the link labels below. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Home | Dessei Community Library</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="head">

    <nav class="nav">

        <a href="index.php" class="logo">
            <img src="myimg.jpg" alt="Library Logo">
            <span>Dessei Library</span>
        </a>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php">Sign In</a>
            <a href="login.php">Admin</a>
        </div>

    </nav>

</header>

<!-- [NOTE] Welcome section: the "Get Started" button leads to register.php. -->
<main class="home">

    <section class="hero">

        <div class="hero-content">

            <h1>Welcome to Dessei Community Library</h1>

            <p>
                Discover knowledge, explore books,
                and build your future through reading.
            </p>

            <a href="register.php" class="btn">
                Get Started
            </a>

        </div>

    </section>

    <section class="features">

        <h2>Our Services</h2>

        <div class="cards">

            <article class="card">
                <h3>📚 Books</h3>
                <p>Explore different books and learning materials.</p>
            </article>

            <article class="card">
                <h3>🎓 Education</h3>
                <p>Improve your knowledge through reading.</p>
            </article>

            <article class="card">
                <h3>🌍 Community</h3>
                <p>Learn and grow together with our community.</p>
            </article>

        </div>

    </section>

</main>

<footer class="footer">
    <p>&copy; 2026 Dessei Community Library. All Rights Reserved.</p>
</footer>

</body>
</html>
