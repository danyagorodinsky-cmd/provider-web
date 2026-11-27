<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(TariffCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('NetProvider — Адмінка');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToRoute('← На сайт', 'fa fa-home', 'app_tariff_index');
        yield MenuItem::linkTo(TariffCrudController::class, 'Тарифи', 'fa fa-wifi');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Категорії', 'fa fa-folder');
    }
}