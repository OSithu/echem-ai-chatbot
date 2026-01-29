# Frontend - Echem AI Chatbot

React frontend for the Echem AI Chatbot application built with Vite and Tailwind CSS.

## Setup

1. Install dependencies (already done):
   ```bash
   npm install
   ```

2. Start the development server:
   ```bash
   npm run dev
   ```

3. Build for production:
   ```bash
   npm run build
   ```

4. Preview production build:
   ```bash
   npm run preview
   ```

## Technologies

- **Vite** - Fast frontend build tool
- **React 18** - UI library
- **Tailwind CSS** - Utility-first CSS framework
- **Axios** - HTTP client for API calls

## Project Structure

```
src/
├── App.jsx          # Main App component
├── main.jsx         # Entry point
└── index.css        # Global styles with Tailwind directives
```

The frontend is configured to proxy API requests to `http://localhost:8000/api` in development.
