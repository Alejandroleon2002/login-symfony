<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('plainPassword', RepeatedType::class, [
            'type' => PasswordType::class,
            'mapped' => false,

            'first_options' => [
                'label' => 'Nueva contraseña',
                'attr' => [
                    'autocomplete' => 'new-password',
                    'placeholder' => 'Introduce tu nueva contraseña',
                    'class' => 'w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-800 placeholder-slate-400 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500',
                ],
            ],

            'second_options' => [
                'label' => 'Repetir contraseña',
                'attr' => [
                    'autocomplete' => 'new-password',
                    'placeholder' => 'Repite la nueva contraseña',
                    'class' => 'w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-800 placeholder-slate-400 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500',
                ],
            ],

            'invalid_message' => 'Las contraseñas no coinciden.',

            'constraints' => [
                new NotBlank(
                    message: 'La contraseña no puede estar vacía.'
                ),
                new Length(
                    min: 6,
                    minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.'
                ),
            ],

            'help' => 'Debe tener al menos 6 caracteres.',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
