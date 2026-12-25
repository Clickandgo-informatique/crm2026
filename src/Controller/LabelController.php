<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LabelController extends AbstractController{
    #[Route(path:"/kanban/labels/create",name:"app_kanban_cards_labels_create")]
    public function create():Response{
        return $this->render('kanban/_kanban_cards_labels_create.html.twig');
    }
}