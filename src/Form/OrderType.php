<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\Dish;
use App\Entity\Order;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Security;

class OrderType extends AbstractType
{
    private Security $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
                $form = $event->getForm();
                $user = $this->security->getUser();
                if ($user instanceof \App\Entity\Client) {
                    // Не добавляем поле выбора клиента для аутентифицированного клиента
                } else {
                    $form->add('client', EntityType::class, [
                        'class' => Client::class,
                        'choice_label' => 'name',
                        'label' => 'Клиент',
                        'required' => true,
                    ]);
                }
            })
            ->add('dishes', EntityType::class, [
                'class' => Dish::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Выберите блюда',
                'required' => true,
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Комментарий к заказу',
                'required' => false,
            ])
            ->add('documentFile', FileType::class, [
                'label' => 'Файл к заказу (PDF, DOCX, TXT, JPG, PNG)',
                'mapped' => false,
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}