# TO-DO-LIST-py

A small, browser-based to-do list application. Despite the repository name, the current implementation is written in PHP, not Python. It stores tasks in a local JSON file and uses Bootstrap for styling.

## Features

- Add tasks from the web page.
- View the current task list.
- Delete tasks.
- Persist tasks in `todo.json` between visits.

Task completion and editing are not implemented in the current version.

## Tech Stack

- PHP 8 or later
- JSON file storage (`todo.json`)
- Bootstrap 5.3.2 CSS, loaded from jsDelivr

There are no Python dependencies, so a `requirements.txt` file is not applicable.

## Run Locally

1. Install PHP 8 or later.
2. Clone the repository and enter its folder:

   ```sh
   git clone https://github.com/TanushriSV/TO-DO-LIST-py.git
   cd TO-DO-LIST-py
   ```

3. Start PHP's built-in development server:

   ```sh
   php -S localhost:8000
   ```

4. Open [http://localhost:8000](http://localhost:8000) in your browser.

## Usage

Enter a task in the input field and select **Add**. The task appears in the list and is saved to `todo.json`. Select **Delete** beside a task to remove it. The JSON file is created in the server's working directory when a task is first added.

> Bootstrap is loaded from a CDN, so an internet connection is needed for its styles.
