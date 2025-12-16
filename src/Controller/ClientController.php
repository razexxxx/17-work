<?php

namespace App\Controller;

use App\Entity\Client;
use App\Repository\OrderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/client')]
#[IsGranted('ROLE_CLIENT')]
class ClientController extends AbstractController
{
    #[Route('/my-orders', name: 'client_my_orders')]
    public function myOrders(
        #[CurrentUser] Client $client,
        OrderRepository $orderRepository
    ): Response {
        $orders = $orderRepository->findBy(['client' => $client], ['id' => 'DESC']);

        return $this->render('client/my_orders.html.twig', [
            'orders' => $orders,
        ]);
    }
}