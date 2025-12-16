<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Dish;
use App\Entity\Order;
use App\Form\ClientType;
use App\Form\DishType;
use App\Form\OrderType;
use App\Repository\ClientRepository;
use App\Repository\DishRepository;
use App\Repository\OrderRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
// #[Route('/admin')] // Убираем или добавляем роль ROLE_ADMIN, если нужно ограничить доступ
// #[IsGranted('ROLE_ADMIN')]

class AdminController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private FileUploader $fileUploader;

    public function __construct(EntityManagerInterface $entityManager, FileUploader $fileUploader)
    {
        $this->entityManager = $entityManager;
        $this->fileUploader = $fileUploader;
    }

    // --- CRUD для Клиентов ---
    #[Route('/admin/clients', name: 'admin_clients')]
    public function clients(ClientRepository $clientRepository): Response
    {
        $clients = $clientRepository->findAll();
        return $this->render('admin/clients.html.twig', [
            'clients' => $clients,
        ]);
    }

    #[Route('/admin/clients/new', name: 'admin_client_new')]
    public function newClient(Request $request): Response
    {
        $client = new Client();
        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hashedPassword = password_hash($form->get('password')->getData(), PASSWORD_DEFAULT);
            $client->setPassword($hashedPassword);
            $this->entityManager->persist($client);
            $this->entityManager->flush();

            $this->addFlash('success', 'Клиент успешно создан.');
            return $this->redirectToRoute('admin_clients');
        }

        return $this->render('admin/client_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/clients/{id}/edit', name: 'admin_client_edit')]
    public function editClient(Client $client, Request $request): Response
    {
        $originalPassword = $client->getPassword();
        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = $form->get('password')->getData();
            if (empty($newPassword)) {
                $client->setPassword($originalPassword);
            } else {
                $client->setPassword(password_hash($newPassword, PASSWORD_DEFAULT));
            }
            $this->entityManager->flush();

            $this->addFlash('success', 'Клиент успешно обновлен.');
            return $this->redirectToRoute('admin_clients');
        }

        return $this->render('admin/client_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/clients/{id}/delete', name: 'admin_client_delete', methods: ['POST'])]
    public function deleteClient(Client $client, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete'.$client->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($client);
            $this->entityManager->flush();

            $this->addFlash('success', 'Клиент успешно удален.');
        }

        return $this->redirectToRoute('admin_clients');
    }
    // --- /CRUD для Клиентов ---

    // --- CRUD для Блюд ---
    #[Route('/admin/dishes', name: 'admin_dishes')]
    public function dishes(DishRepository $dishRepository): Response
    {
        $dishes = $dishRepository->findAll();
        return $this->render('admin/dishes.html.twig', [
            'dishes' => $dishes,
        ]);
    }

    #[Route('/admin/dishes/new', name: 'admin_dish_new')]
    public function newDish(Request $request): Response
    {
        $dish = new Dish();
        $form = $this->createForm(DishType::class, $dish);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                $fileName = $this->fileUploader->uploadDishImage($imageFile);
                $dish->setImageName($fileName);
                $dish->setImageSize($imageFile->getSize());
            }
            $this->entityManager->persist($dish);
            $this->entityManager->flush();

            $this->addFlash('success', 'Блюдо успешно создано.');
            return $this->redirectToRoute('admin_dishes');
        }

        return $this->render('admin/dish_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/dishes/{id}/edit', name: 'admin_dish_edit')]
    public function editDish(Dish $dish, Request $request): Response
    {
        $form = $this->createForm(DishType::class, $dish);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                $fileName = $this->fileUploader->uploadDishImage($imageFile);
                $dish->setImageName($fileName);
                $dish->setImageSize($imageFile->getSize());
            }
            $this->entityManager->flush();

            $this->addFlash('success', 'Блюдо успешно обновлено.');
            return $this->redirectToRoute('admin_dishes');
        }

        return $this->render('admin/dish_form.html.twig', [
            'form' => $form->createView(),
            'dish' => $dish,
        ]);
    }

    #[Route('/admin/dishes/{id}/delete', name: 'admin_dish_delete', methods: ['POST'])]
    public function deleteDish(Dish $dish, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete'.$dish->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($dish);
            $this->entityManager->flush();

            $this->addFlash('success', 'Блюдо успешно удалено.');
        }

        return $this->redirectToRoute('admin_dishes');
    }
    // --- /CRUD для Блюд ---

    // --- CRUD для Заказов ---
    #[Route('/admin/orders', name: 'admin_orders')]
    public function orders(OrderRepository $orderRepository): Response
    {
        $orders = $orderRepository->findAll();
        return $this->render('admin/orders.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/admin/orders/new', name: 'admin_order_new')]
    public function newOrder(Request $request): Response
    {
        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // --- Ключевое изменение ---
            // Устанавливаем клиента, если он аутентифицирован и поле выбора клиента не отображалось
            $user = $this->getUser();
            if ($user instanceof \App\Entity\Client && !$form->has('client')) {
                 $order->setClient($user);
            }
            // --- /Ключевое изменение ---

            $documentFile = $form->get('documentFile')->getData();
            if ($documentFile) {
                $fileName = $this->fileUploader->uploadOrderDocument($documentFile);
                $order->setDocumentName($fileName);
                $order->setDocumentSize($documentFile->getSize());
            }
            $this->entityManager->persist($order);
            $this->entityManager->flush();

            $this->addFlash('success', 'Заказ успешно создан.');
            return $this->redirectToRoute('admin_orders');
        }

        return $this->render('admin/order_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/orders/{id}/edit', name: 'admin_order_edit')]
    public function editOrder(Order $order, Request $request): Response
    {
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $documentFile = $form->get('documentFile')->getData();
            if ($documentFile) {
                $fileName = $this->fileUploader->uploadOrderDocument($documentFile);
                $order->setDocumentName($fileName);
                $order->setDocumentSize($documentFile->getSize());
            }
            $this->entityManager->flush();

            $this->addFlash('success', 'Заказ успешно обновлен.');
            return $this->redirectToRoute('admin_orders');
        }

        return $this->render('admin/order_form.html.twig', [
            'form' => $form->createView(),
            'order' => $order,
        ]);
    }

    #[Route('/admin/orders/{id}/delete', name: 'admin_order_delete', methods: ['POST'])]
    public function deleteOrder(Order $order, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete'.$order->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($order);
            $this->entityManager->flush();

            $this->addFlash('success', 'Заказ успешно удален.');
        }

        return $this->redirectToRoute('admin_orders');
    }

    #[Route('/admin/export-orders', name: 'admin_export_orders_xlsx')]
    public function exportOrdersToXlsx(OrderRepository $orderRepository): Response
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID Заказа');
        $sheet->setCellValue('B1', 'Клиент');
        $sheet->setCellValue('C1', 'Телефон клиента');
        $sheet->setCellValue('D1', 'Блюда');
        $sheet->setCellValue('E1', 'Комментарий');

        $orders = $orderRepository->findAll();
        $rowIndex = 2;
        foreach ($orders as $order) {
            $sheet->setCellValue("A$rowIndex", $order->getId());
            $sheet->setCellValue("B$rowIndex", $order->getClient()->getName());
            $sheet->setCellValue("C$rowIndex", $order->getClient()->getPhone());

            $dishNames = [];
            foreach ($order->getDishes() as $dish) {
                $dishNames[] = $dish->getName();
            }
            $sheet->setCellValue("D$rowIndex", implode(', ', $dishNames));

            $sheet->setCellValue("E$rowIndex", $order->getComment() ?? '');

            $rowIndex++;
        }

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $fileName = 'orders_export_' . date('Y-m-d_H-i-s') . '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_export_');
        $writer->save($tempFile);

        $response = new Response(file_get_contents($tempFile));
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->headers->set('Cache-Control', 'max-age=0');

        unlink($tempFile);

        return $response;
    }
    // --- /CRUD для Заказов ---
}