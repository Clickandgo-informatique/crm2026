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

console.log("app.ts initialisé");

const componentManager = new ComponentManager();

const sidebarToggle = new SidebarToggle();
sidebarToggle.initialize();

const flashManager = new FlashManager();
const modalManager = new ModalManager();

const ajaxManager = new AjaxManager(modalManager, flashManager);

componentManager.register("flash", flashManager);
componentManager.register("ajax", ajaxManager);
componentManager.register("planning", new PlanningComponent());
componentManager.register("boardpage", new BoardPageComponent());
componentManager.register("checklist", new TaskListBuilder());

componentManager.initialize();

export { componentManager, flashManager, modalManager, ajaxManager };
