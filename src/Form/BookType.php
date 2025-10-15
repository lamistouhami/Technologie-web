<?php

namespace App\Form;

use App\Entity\Book;
use App\Entity\Author;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
    ->add('title', TextType::class)
    ->add('publicationDate', DateType::class, [
                'widget' => 'single_text', // pour utiliser un input HTML5 date
                'required' => false,
            ])
    ->add('published', CheckboxType::class, [
        'required' => false,
    ])
    ->add('category', ChoiceType::class, [
        'choices' => [
            'Science-Fiction' => 'Science-Fiction',
            'Mystery' => 'Mystery',
            'Autobiography' => 'Autobiography',
        ],
    ])
    ->add('author', EntityType::class, [
        'class' => Author::class,
        'choice_label' => 'username',
    ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}
