<?php

declare(strict_types=1);

namespace Athorrent\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

use function is_string;

/**
 * @extends AbstractType<mixed>
 */
class LoginType extends AbstractType
{
    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'action' => $this->urlGenerator->generate('login_check'),
            'csrf_field_name' => '_csrf_token',
            'csrf_token_id' => 'authenticate',
            'reauthentication' => false,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                '_username',
                TextType::class,
                [
                    'label' => 'login.username',
                    'attr' => ['autofocus' => true, 'autocomplete' => 'username'],
                ],
            )
            ->add(
                '_password',
                PasswordType::class,
                [
                    'label' => 'login.password',
                    'attr' => ['autocomplete' => 'current-password'],
                ],
            );

        if (!$options['reauthentication']) {
            $builder->add('_remember_me', CheckboxType::class, [
                'label' => 'login.remember_me',
                'required' => false,
                'data' => true,
            ]);
        }

        $builder->add(
            'login',
            SubmitType::class,
            ['label' => $options['reauthentication'] ? 'login.reauthenticate' : 'login.submit'],
        );

        // Preserve locale: login_check is not localized, so default redirect would use "fr".
        if (!$this->hasStoredTargetPath()) {
            $builder->add('_target_path', HiddenType::class, [
                'data' => $this->urlGenerator->generate('files_listFiles'),
            ]);
        }
    }

    public function getBlockPrefix(): string
    {
        return '';
    }

    private function hasStoredTargetPath(): bool
    {
        $request = $this->requestStack->getCurrentRequest();

        if ($request === null || !$request->hasSession()) {
            return false;
        }

        $targetPath = $request->getSession()->get('_security.main.target_path');

        return is_string($targetPath) && $targetPath !== '';
    }
}
