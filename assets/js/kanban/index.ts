import {initBoardsPage } from "./boards/boards";

console.log("kanban activé");

document.addEventListener("DOMContentLoaded", () => {
    const boardsGrid=document.querySelector('.boards-grid');
    const addBoardBtn = document.querySelector(".add-board-btn");
    addBoardBtn?.addEventListener("click", () => {
        initBoardsPage
        console.log("bouton cliqué");
    });
});
