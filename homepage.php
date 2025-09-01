<?php
// Start the session (if you're using session management)
session_start();

// Optional: Add authentication check
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XAMFLIX - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vid.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="#" class="logo">
                <img src="Logo.jpg" alt="Logo">
                XAMFLIX
            </a>
            <ul class="nav-links">
                <li><a href="logout.php">LOG OUT</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <!-- Main video player -->
        <video src="./Video Trailers/1_ThePaleBlueEye.mp4" class="slider" loop controls></video>

        <!-- Thumbnail-based slider -->
        <div class="scrollable-container">
            <ul>
                <li onclick="videoslider('./Video Trailers/1_ThePaleBlueEye.mp4')">
                    <img src="./Video Pictures/1_PaleBlueEye.jpg" alt="The Pale Blue Eye" />
                    <div class="movie-description">
                    </div>
                </li>
                <li onclick="videoslider('./Video Trailers/2_TheCurrentWar2.mp4')">
                    <img src="./Video Pictures/2_TheCurrentWar.jpg" alt="The Current War" />
                </li>
                <li onclick="videoslider('./Video Trailers/3_TheGrandBudapest3.mp4')">
                    <img src="./Video Pictures/3_TheGrandBudapest.jpg" alt="The Grand Budapest" />
                </li>
                <li onclick="videoslider('./Video Trailers/4_EscapeFromAlcatraz4.mp4')">
                    <img src="./Video Pictures/4_EscapeFromAlcatraz.jpg" alt="Escape From Alcatraz" />
                </li>
                <li onclick="videoslider('./Video Trailers/5_Nobody.mp4')">
                    <img src="./Video Pictures/5_Nobody.jpg" alt="Nobody" />
                </li>
                <li onclick="videoslider('./Video Trailers/6_Mickey176.mp4')">
                    <img src="./Video Pictures/6_Mickey17.jpg" alt="Mickey 17" />
                </li>
                <li onclick="videoslider('./Video Trailers/7_CelesteAndJesseForever7.mp4')">
                    <img src="./Video Pictures/7_C&J.jpg" alt="Celeste and Jesse Forever" />
                </li>
                <li onclick="videoslider('./Video Trailers/8_Akira8.mp4')">
                    <img src="./Video Pictures/8_Akira.jpg" alt="Akira" />
                </li>
                <li onclick="videoslider('./Video Trailers/9_AnneOfTheGreenGables9.mp4')">
                    <img src="./Video Pictures/9_AnneOfTheGreenGables.jpg" alt="Anne of the Green Gables" />
                </li>
                <li onclick="videoslider('./Video Trailers/10_MontyPython10.mp4')">
                    <img src="./Video Pictures/10_MontyPython.jpg" alt="Monty Python" />
                </li>
            </ul>
        </div>
    </div>

    <div id="movieModal" class="movie-modal">
        <div class="movie-modal-content">
            <span class="close-modal">&times;</span>
            <h2 id="modalTitle"></h2>
            <img id="modalImage" class="movie-modal-image" src="" alt="Movie Poster">
            <p id="modalDescription"></p>
            <div class="movie-modal-details">
                <span id="modalGenre"></span>
                <span id="modalYear"></span>
            </div>
        </div>
    </div>

    <script>
        // Movie data array
        const movies = [
            {
                title: "The Pale Blue Eye",
                description: "A veteran detective teams up with a young cadet to investigate a murder at West Point in 1830, uncovering a dark mystery that challenges their resolve.",
                trailer: "./Video Trailers/1_ThePaleBlueEye.mp4",
                image: "./Video Pictures/1_PaleBlueEye.jpg",
                genre: "Mystery Thriller",
                year: 2022
            },
            {
                title: "The Current War",
                description: "The intense rivalry between Thomas Edison and George Westinghouse unfolds as they compete to electrify America and determine the future of electricity.",
                trailer: "./Video Trailers/2_TheCurrentWar2.mp4",
                image: "./Video Pictures/2_TheCurrentWar.jpg",
                genre: "Historical Drama",
                year: 2017
            },
            {
                title: "The Grand Budapest Hotel",
                description: "A legendary concierge and his young protégé become entangled in a complex adventure involving stolen art, family fortunes, and a changing European landscape.",
                trailer: "./Video Trailers/3_TheGrandBudapest3.mp4",
                image: "./Video Pictures/3_TheGrandBudapest.jpg",
                genre: "Comedy Drama",
                year: 2014
            },
            {
                title: "Escape From Alcatraz",
                description: "Frank Morris (Clint Eastwood), a hardened con with a history of prison breaks, is sent to serve the rest of his life sentence at Alcatraz -- America's most infamously brutal and inescapable maximum security prison. Morris quickly realizes the prison's dehumanizing effects and clashes with its cruel warden (Patrick McGoohan). Fed up with life at Alcatraz, Morris and two convict brothers (Fred Ward, Jack Thibeau) meticulously plan the unthinkable: an escape from the island.",
                trailer: "./Video Trailers/4_EscapeFromAlcatraz4.mp4",
                image: "./Video Pictures/4_EscapeFromAlcatraz.jpg",
                genre: "Thriller, Action",
                year: 1979
            },
            {
                title: "Nobody",
                description: "Hutch Mansell fails to defend himself or his family when two thieves break into his suburban home one night. The aftermath of the incident soon strikes a match to his long-simmering rage. In a barrage of fists, gunfire and squealing tires, Hutch must now save his wife and son from a dangerous adversary -- and ensure that he will never be underestimated again.",
                trailer: "./Video Trailers/5_Nobody.mp4",
                image: "./Video Pictures/5_Nobody.jpg",
                genre: "Action, Thriller",
                year: 2021
            },
            {
                title: "Mickey 17",
                description: "A disposable employee is sent on a human expedition to colonize the ice world Niflheim. After one iteration dies, a new body is regenerated with most of his memories intact.",
                trailer: "./Video Trailers/6_Mickey176.mp4",
                image: "./Video Pictures/6_Mickey17.jpg",
                genre: "Sci-Fi",
                year: 2025
            },
            {
                title: "Celeste And Jesse Forever",
                description: "Longtime sweethearts Celeste (Rashida Jones) and Jesse (Andy Samberg) married young, but are now drifting apart. Celeste is an ambitious business owner, while Jesse has a more laid-back attitude toward life and work. Celeste wants a divorce and believes that she and Jesse can remain friends. Jesse passively goes along with her plans, even though he is still in love with her. However, as the reality of their separation sinks in, Celeste begins to have second thoughts.",
                trailer: "./Video Trailers/7_CelesteAndJesseForever7.mp4",
                image: "./Video Pictures/7_C&J.jpg",
                genre: "Romantic Comedy",
                year: 2012
            },
            {
                title: "Akira",
                description: "In 1988 the Japanese government drops an atomic bomb on Tokyo after ESP experiments on children go awry. In 2019, 31 years after the nuking of the city, Kaneda, a bike gang leader, tries to save his friend Tetsuo from a secret government project. He battles anti-government activists, greedy politicians, irresponsible scientists and a powerful military leader until Tetsuo's supernatural powers suddenly manifest. A final battle is fought in Tokyo Olympiad exposing the experiment's secrets.",
                trailer: "./Video Trailers/8_Akira8.mp4",
                image: "./Video Pictures/8_Akira.jpg",
                genre: "Anime, Sci-Fi",
                year: 1988
            },
            {
                title: "Anne of The Green Gables",
                description: "Matthew Cuthbert and his crotchety sister Marilla contact a local orphanage to request a young boy who might serve as a farmhand on their Prince Edward Island estate called Green Gables.",
                trailer: "./Video Trailers/9_AnneOfTheGreenGables9.mp4",
                image: "./Video Pictures/9_AnneOfTheGreenGables.jpg",
                genre: "Drama, Family",
                year: 1985
            },
            {
                title: "Monty Python And The Holy Grail",
                description: "A comedic send-up of the grim circumstances of the Middle Ages as told through the story of King Arthur and framed by a modern-day murder investigation.",
                trailer: "./Video Trailers/10_MontyPython10.mp4",
                image: "./Video Pictures/10_MontyPython.jpg",
                genre: "Comedy",
                year: 1975
            }
        ];

        // Get modal elements
        const modal = document.getElementById('movieModal');
        const closeModal = document.querySelector('.close-modal');
        const modalTitle = document.getElementById('modalTitle');
        const modalImage = document.getElementById('modalImage');
        const modalDescription = document.getElementById('modalDescription');
        const modalGenre = document.getElementById('modalGenre');
        const modalYear = document.getElementById('modalYear');

        // Function to change the video source
        function videoslider(videoSrc) {
            const videoElement = document.querySelector('.slider');
            videoElement.src = videoSrc;
            videoElement.play(); // Optional: Start playing the video immediately
        }

        // Thumbnail click event
        document.querySelectorAll('.scrollable-container ul li').forEach((li, index) => {
            li.setAttribute('data-movie-index', index);
            li.addEventListener('click', function() {
                const movieIndex = this.getAttribute('data-movie-index');
                const movie = movies[movieIndex];
                
                // Set modal content
                modalTitle.textContent = movie.title;
                modalImage.src = movie.image;
                modalDescription.textContent = movie.description;
                modalGenre.textContent = `Genre: ${movie.genre}`;
                modalYear.textContent = `Year: ${movie.year}`;
                
                // Show modal
                modal.style.display = 'flex';
                
                // Change video
                videoslider(movie.trailer);
            });
        });

        // Close modal
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Close modal if clicked outside
        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>
