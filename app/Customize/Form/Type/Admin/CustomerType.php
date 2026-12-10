<?php

namespace Customize\Form\Type\Admin;

use Customize\Entity\Master\BusinessConfig;
//use Customize\Entity\Customer;
use Eccube\Common\EccubeConfig;
use Eccube\Entity\Customer;
use Eccube\Form\Type\AddressType;
use Eccube\Form\Type\KanaType;
use Eccube\Form\Type\Master\CustomerStatusType;
use Eccube\Form\Type\Master\JobType;
use Eccube\Form\Type\Master\SexType;
use Eccube\Form\Type\NameType;
use Eccube\Form\Type\PhoneNumberType;
use Eccube\Form\Type\PostalType;
use Eccube\Form\Type\RepeatedPasswordType;
use Eccube\Form\Validator\Email;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class CustomerType extends AbstractType
{
    /**
     * @var EccubeConfig
     */
    protected $eccubeConfig;

    /**
     * CustomerType constructor.
     *
     * @param EccubeConfig $eccubeConfig
     */
    public function __construct(EccubeConfig $eccubeConfig)
    {
        $this->eccubeConfig = $eccubeConfig;
    }

    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', NameType::class, [
                'required' => true,
            ])
            ->add('kana', KanaType::class, [
                'required' => false,
            ])
            ->add('company_name', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Assert\Length([
                        'max' => $this->eccubeConfig['eccube_stext_len'],
                    ]),
                ],
            ])
            ->add('postal_code', PostalType::class, [
                'required' => false,
            ])
            ->add('address', AddressType::class, [
                'required' => false,
            ])
            ->add('phone_number', PhoneNumberType::class, [
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'required' => false,
//                'constraints' => [
//                    new Assert\NotBlank(),
//                    new Email(null, null, $this->eccubeConfig['eccube_rfc_email_check'] ? 'strict' : null),
//                    new Assert\Length([
//                        'max' => $this->eccubeConfig['eccube_email_len'],
//                    ]),
//                ],
                'attr' => [
                    'placeholder' => 'common.mail_address_sample',
                ],
            ])
            ->add('sex', SexType::class, [
                'required' => false,
            ])
            ->add('job', JobType::class, [
                'required' => false,
            ])
            ->add('birth', BirthdayType::class, [
                'required' => false,
                'input' => 'datetime',
                'years' => range(date('Y'), date('Y') - $this->eccubeConfig['eccube_birth_max']),
                'widget' => 'single_text',
                'placeholder' => ['year' => '----', 'month' => '--', 'day' => '--'],
                'constraints' => [
                    new Assert\LessThanOrEqual([
                        'value' => date('Y-m-d', strtotime('-1 day')),
                        'message' => 'form_error.select_is_future_or_now_date',
                    ]),
                    new Assert\Range([
                        'min'=> '0003-01-01',
                        'minMessage' => 'form_error.out_of_range',
                    ]),
                ],
            ])
            ->add('plain_password', RepeatedPasswordType::class)
            ->add('status', CustomerStatusType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('payment_type', ChoiceType::class, [
                'label' => 'admin.business.kind',
                'required' => true,
                'expanded' => true,
                'multiple' => false,
                'choices' => array_flip(BusinessConfig::BUSINESS_PAYMENT),
            ])
/*
            ->add(
                'point',
                NumberType::class,
                [
                    'required' => false,
                    'constraints' => [
                        new Assert\NotBlank(),
                        new Assert\Range([
                            'min' => "-".$this->eccubeConfig['eccube_price_max'],
                            'max' => $this->eccubeConfig['eccube_price_max']])
                    ],
                ]
            )
*/
            ->add('bank_name', TextType::class, [
                'label' => 'admin.bank.name',
                'required' => false,
            ])
            ->add('bank_code', TextType::class, [
                'label' => 'admin.bank.code',
                'required' => false,
            ])
            ->add('bank_branch_name', TextType::class, [
                'label' => 'admin.bank.branch.name',
                'required' => false,
            ])
            ->add('bank_branch_code', TextType::class, [
                'label' => 'admin.bank.branch.code',
                'required' => false,
            ])
            ->add('bank_account_type', TextType::class, [
                'label' => 'admin.bank.account.type',
                'required' => false,
            ])
            ->add('bank_account_number', TextType::class, [
                'label' => 'admin.bank.account.number',
                'required' => false,
            ])
            ->add('bank_account_name', TextType::class, [
                'label' => 'admin.bank.account.name',
                'required' => false,
            ])
            ->add('bank_account_name_kana', TextType::class, [
                'label' => 'admin.bank.account.name.kana',
                'required' => false,
            ])
            ->add('transferee_account', TextType::class, [
                'label' => 'admin.config.transferee_account',
                'required' => false,
            ])
            ->add('support_ticket_user', ChoiceType::class, [
                'label' => 'common.support.ticket',
                'choices' => ['利用なし' => 0, '利用あり' => 1],
                'expanded' => true,
                'multiple' => false,
                'required' => true,
            ])
            ->add('note', TextareaType::class, [
                'required' => false,
                'constraints' => [
                    new Assert\Length([
                        'max' => $this->eccubeConfig['eccube_ltext_len'],
                    ]),
                ],
            ])
            ->add('invoice_sender_type', ChoiceType::class, [
                'label' => 'admin.business.invoice.sender.type',
                'required' => true,
                'expanded' => true,
                'multiple' => false,
                'choices' => array_flip(BusinessConfig::INVOICE_SENDER_TYPE),
            ])
            ->add('sender_name', TextType::class, [
                'required' => false,
            ])
            ->add('sender_postal_code', PostalType::class, [
                'required' => false,
            ])
            ->add('sender_addr01', TextType::class, [
                'required' => false,
            ])
            ->add('sender_addr02', TextType::class, [
                'required' => false,
            ])
            ->add('sender_phone_number', PhoneNumberType::class, [
                'required' => false,
            ])
            ;

        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            /** @var Customer $Customer */
            $Customer = $event->getData();
            if ($Customer->getPlainPassword() != '' && $Customer->getPlainPassword() == $Customer->getEmail()) {
                $form['plain_password']['first']->addError(new FormError(trans('common.password_eq_email')));
            }
        });
/*
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $Customer = $event->getData();

            // ポイント数が入力されていない場合0を登録
            if (is_null($Customer->getPoint())) {
                $Customer->setPoint(0);
            }
        });
*/
    }

    /**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => 'Eccube\Entity\Customer',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'admin_customer';
    }
}
