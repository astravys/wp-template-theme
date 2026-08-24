# Template for classic WordPress theme
## Tailwind installation
1. `npm install tailwindcss @tailwindcss/cli`
2. `npx @tailwindcss/cli -i ./src/input.css -o ./src/output.css --watch`
3. `package.json` ```{
    "scripts": {
        "dev": "npx @tailwindcss/cli -i ./src/input.css -o ./assets/css/tailwind.css --watch",
        "build": "npx @tailwindcss/cli -i ./src/input.css -o ./assets/css/tailwind.css --minify"
    },
    "devDependencies": {
        "@tailwindcss/cli": "^4.3.3",
        "tailwindcss": "^4.3.3"
    }
}```
4. `npm run dev`
5. `npm run build`