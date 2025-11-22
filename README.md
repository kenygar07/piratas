# One Piece Straw Hat Pirates Web App

This is a web application that displays information about the main characters of the Straw Hat Pirates crew from One Piece, using Bootstrap 5 for the interface and PHP for the backend.

## Features

- Displays the main Straw Hat Pirates characters with their images, names, and details
- Shows character roles, positions, aliases, and abilities
- Search functionality to find specific crew members
- Responsive design using Bootstrap 5
- Modal-based character detail view
- Focused specifically on the main 5 crew members (Luffy, Zoro, Nami, Usopp, Sanji)

## Technology Stack

- PHP for backend data management
- Bootstrap 5 for responsive UI
- JavaScript for dynamic content loading
- Static data for character information
- Bootstrap Icons for pirate-themed icons

## Installation

1. Place this project in your web server directory (e.g., htdocs for XAMPP)
2. Access the application via your web browser

## Usage

1. Open the application in your web browser
2. Browse through the main Straw Hat crew members
3. Click on any character card to see more details in a modal
4. Use the search bar to find specific crew members

## Characters Featured

1. **Monkey D. Luffy** - The protagonist. Captain of the Straw Hat Pirates.
2. **Roronoa Zoro** - The swordsman of the crew and Luffy's right hand.
3. **Nami** - The navigator of the group.
4. **Usopp** - The sniper and inventor of the crew.
5. **Sanji** - The cook and fighter with leg techniques.

## Files Structure

```
piratas/
├── index.php              # Main page with character grid
├── api.php                # PHP class to manage Straw Hat crew data
├── get_character.php      # Endpoint to retrieve specific character details
├── search_characters.php  # Endpoint to search for characters in the crew
├── css/style.css          # Custom CSS styles with pirate theme
├── js/main.js             # Additional JavaScript functionality
└── README.md              # Project documentation
```