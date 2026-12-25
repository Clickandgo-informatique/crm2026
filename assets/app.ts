import "./styles/app.css";
import "./js/theme.js";

import { SidebarToggle } from "./js/components/sidebar-toggle.ts";
import { TaskListBuilder } from "./js/components/tasklist-builder.ts";
import { PlanningComponent } from "./js/planning/index.ts";
import { ComponentManager } from "./js/services/component-manager.ts";
import { FlashManager } from "./js/services/flash-manager.ts";
import { ModalManager } from "./js/services/modal-manager.ts";
import { AjaxManager } from "./js/services/ajax-manager.ts";
import { BoardPageComponent } from "./js/kanban/board/board-page.ts";
import ColorManager from "./js/managers/ColorManager.ts";
import ColorGrid from "./js/components/ColorGrid.ts";

console.log("app.ts initialisé");

const componentManager = new ComponentManager();

const sidebarToggle = new SidebarToggle();
sidebarToggle.initialize();

const flashManager = new FlashManager();
const modalManager = new ModalManager();
const colorManager = new ColorManager();

const ajaxManager = new AjaxManager(modalManager, flashManager,componentManager);

componentManager.register("flash", flashManager);
componentManager.register("ajax", ajaxManager);
componentManager.register("planning", new PlanningComponent());
componentManager.register("boardpage", new BoardPageComponent());
componentManager.register("checklist", new TaskListBuilder());
componentManager.register("colorGrid", new ColorGrid(colorManager));

componentManager.initialize();

export { componentManager, flashManager, modalManager, ajaxManager };
