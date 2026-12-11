<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FMC | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="https://picsum.photos/seed/himal-logo/80/80" alt="Himal Learn logo, a small mountain peak" class="logo">
      <div>
        <h1>Fishtail Mountain College</h1>
        <p class="tagline">Study resources for every student, from first week to final exam.</p>
      </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#tutorial">Tutorial</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#tips">Study Tips</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page">
    <main>

      <section id="home" class="hero">
        <h2>Learn at your own pace</h2>
        <p>Himal Learn brings notes, video lessons, podcasts and practice material into one place. Pick a subject below, follow the guided modules and track what you have covered.</p>
        <ul class="stats">
          <li><strong>6</strong> subjects</li>
          <li><strong>48</strong> modules</li>
          <li><strong>120+</strong> practice questions</li>
        </ul>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <article class="card">
            <img src="https://picsum.photos/seed/webdev/600/400" alt="Laptop showing lines of web code">
            <h3>Web Development Basics</h3>
            <p>Build pages with HTML and CSS, then add layout and responsive design.</p>
            <ul>
              <li>8 modules</li>
              <li>Beginner level</li>
            </ul>
            <a href="#tutorial" class="btn">View course</a>
          </article>

          <article class="card">
            <img src="https://picsum.photos/seed/python/600/400" alt="Student writing Python code at a desk">
            <h3>Python Programming</h3>
            <p>Variables, loops, functions and small projects to practise each idea.</p>
            <ul>
              <li>10 modules</li>
              <li>Beginner level</li>
            </ul>
            <a href="#courses" class="btn">View course</a>
          </article>

          <article class="card">
            <img src="https://picsum.photos/seed/cyber/600/400" alt="Padlock icon over a digital network background">
            <h3>Cyber Security Essentials</h3>
            <p>Passwords, networks, common attacks and how to stay safe online.</p>
            <ul>
              <li>7 modules</li>
              <li>Intermediate level</li>
            </ul>
            <a href="#courses" class="btn">View course</a>
          </article>

          <article class="card">
            <img src="https://picsum.photos/seed/database/600/400" alt="Rows of servers in a data centre">
            <h3>Databases and SQL</h3>
            <p>Design tables, write queries and understand how data is stored.</p>
            <ul>
              <li>6 modules</li>
              <li>Intermediate level</li>
            </ul>
            <a href="#courses" class="btn">View course</a>
          </article>
        </div>
      </section>

      <section id="tutorial">
        <h2>Tutorial: Your First Web Page</h2>
        <article class="tutorial">
          <figure>
            <img src="https://picsum.photos/seed/firstpage/800/500" alt="Code editor beside a browser showing a simple web page">
            <figcaption>Figure 1: Write code in an editor and see the result in the browser.</figcaption>
          </figure>
          <div class="tutorial-text">
            <p>Every web page starts with a simple structure. Follow these steps to build yours:</p>
            <ol>
              <li>Create a file named <code>index.html</code>.</li>
              <li>Add a <code>header</code>, <code>main</code> and <code>footer</code>.</li>
              <li>Link a <code>style.css</code> file in the head.</li>
              <li>Open the page in your browser and refresh after each change.</li>
            </ol>
            <p>Need more help? Read the <a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">MDN Learn Web Development guide</a>.</p>
          </div>
        </article>
      </section>

      <section id="media">
        <h2>Watch &amp; Listen</h2>
        <div class="media-row">
          <article class="media-item">
            <h3>Video lesson: Introduction</h3>
            <video controls poster="https://picsum.photos/seed/videoposter/640/360">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <p>A short sample lesson. Replace it with your own recorded class.</p>
          </article>

          <article class="media-item">
            <h3>Podcast: Study Smarter</h3>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p>Listen on the go. Each episode covers one study habit in under ten minutes.</p>
          </article>
        </div>
      </section>

      <section id="tips">
        <h2>Study Tips</h2>
        <ul class="tips">
          <li>Study in short blocks of 25 minutes, then take a 5 minute break.</li>
          <li>Write notes in your own words instead of copying.</li>
          <li>Test yourself with practice questions before the exam.</li>
          <li>Review new material the same day you learn it.</li>
          <li>Ask questions early and join a study group.</li>
        </ul>
      </section>

    </main>

    <aside class="sidebar">
      <section>
        <h2>Announcements</h2>
        <article>
          <h3>Week 2 modules open</h3>
          <p>New CSS layout lessons are available now.</p>
        </article>
        <article>
          <h3>Mock quiz on Friday</h3>
          <p>A practice quiz covering Week 1 topics.</p>
        </article>
      </section>

      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a></li>
        </ul>
      </section>

      <section>
        <h2>Upcoming</h2>
        <ul>
          <li>Mon: Workshop session</li>
          <li>Wed: Library hours extended</li>
          <li>Fri: Mock quiz</li>
        </ul>
      </section>
    </aside>
  </div>

  <footer id="contact" class="site-footer">
    <section>
      <h2>Himal Learn</h2>
      <p>Free learning resources for students.</p>
    </section>
    <section>
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#tips">Study tips</a></li>
      </ul>
    </section>
    <section>
      <h2>Contact</h2>
      <p>help@fmc.example<br>Kathmandu, Nepal</p>
    </section>
    <p class="copyright">&copy; 2026 Fishtail Mountain College. Built for the Week 1 workshop.</p>
  </footer>

</body>
</html>