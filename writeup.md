# Hoops Hub: Basketball Stat Tracker
**Project Write-up**

## Project Choice & Passion
For this project, I chose to build a web application centered around **Basketball**, specifically a shooting stat tracker called "Hoops Hub". Basketball is a dynamic, statistics-driven sport where players are constantly trying to improve their shooting percentages. Tracking makes and misses can provide valuable insights into a player's performance over time. I chose this because it translates perfectly into a web application: it requires structured data (HTML), can benefit greatly from a premium, energetic sports aesthetic (CSS), needs immediate mathematical feedback (JavaScript), and requires persistent data storage to track history (PHP). 

## Technology Usage

### 1. HTML (Structure)
HTML forms the backbone of Hoops Hub. I used semantic HTML5 tags like `<header>`, `<main>`, `<section>`, and `<form>` to structure the document logically. The layout is divided into two primary sections: an input form where users enter their shooting session details (Player Name, Shot Type, Shots Made, and Attempts), and a display area where past sessions are listed.

### 2. CSS (Styling and Layout)
To give the application a premium sports feel, I utilized a dark theme with vibrant orange accents (representing a basketball). I used CSS Variables for consistent color theming and CSS Grid/Flexbox for a responsive layout that adapts to both desktop and mobile screens. A key design choice was implementing **glassmorphism** (`backdrop-filter: blur()`) on the panels to give the UI a modern, deep, and slightly translucent appearance against the dynamic background gradient. Micro-animations, such as hover effects on buttons and list items, were added to make the interface feel alive and interactive.

### 3. JavaScript (Interactivity)
JavaScript is used extensively on the client side to enhance the user experience. First, it provides real-time interactivity: as the user types their "Shots Made" and "Attempts", JavaScript dynamically calculates and displays their shooting percentage on the screen, changing color (red or orange) based on performance. Second, it intercepts the form submission to prevent the default page reload. It validates the input (ensuring makes don't exceed attempts) and uses the `fetch` API to send an AJAX request to the server, making the app feel incredibly fast and seamless.

### 4. PHP (Server-Side Processing)
PHP acts as the backend engine. When the JavaScript `fetch` API sends a POST request to `process.php`, the PHP script takes over. It sanitizes the input using `htmlspecialchars` and validates the numeric data using `filter_var`. Once validated, it calculates the final percentage, timestamps the entry, and appends it to a server-side JSON file (`stats.json`). Finally, it returns the updated list of stats back to the frontend as a JSON response, allowing JavaScript to update the UI without reloading the page.

## Challenge & Solution
**Challenge:** One significant challenge was handling the asynchronous communication between JavaScript and PHP, specifically ensuring that when a new stat was submitted, the UI updated immediately with the new data without losing the premium feel of a single-page application.
**Solution:** I solved this by abandoning traditional PHP form handling (which reloads the page) and instead implemented an AJAX flow. In `script.js`, I prevented the default form submission (`e.preventDefault()`). The PHP script was designed to act as an API endpoint, returning JSON (`echo json_encode()`) instead of HTML. Upon a successful response, JavaScript parses this JSON and dynamically reconstructs the DOM elements for the stats list, ensuring a smooth, app-like experience.

## Future Improvement
If I were to expand this project in the future, I would integrate a **relational database (like MySQL)** instead of a flat JSON file. This would allow for user authentication, enabling individual players to log in and see only their own stats. Additionally, I would add a JavaScript charting library (like Chart.js) to visually plot a player's shooting percentage over time on a line graph, providing deeper analytical insights into their performance trends.
