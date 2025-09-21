<?php

namespace Botble\JobBoard\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Facades\EmailHandler;
use Botble\Base\Facades\PanelSectionManager;
use Botble\Base\PanelSections\PanelSectionItem;
use Botble\Base\Supports\DashboardMenuItem;
use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Plugins\JobBoard\Contracts\JobBoard as JobBoardContract;
use Plugins\JobBoard\Supports\JobBoardSupport;
use Botble\JobBoard\Models\JobBoard;
use Botble\JobBoard\Models\Application;
use Plugins\JobBoard\Repositories\Eloquent\JobRepository;
use Plugins\JobBoard\Repositories\Eloquent\ApplicationRepository;
use Plugins\JobBoard\Repositories\Interfaces\JobInterface;
use Plugins\JobBoard\Repositories\Interfaces\ApplicationInterface;
use Botble\LanguageAdvanced\Supports\LanguageAdvancedManager;
use Botble\Setting\PanelSections\SettingOthersPanelSection;
use Illuminate\Http\Request;

class JobBoardServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        // Bind your repositories
        $this->app->bind(JobInterface::class, function () {
            return new JobRepository(new JobBoard());
        });

        $this->app->bind(ApplicationInterface::class, function () {
            return new ApplicationRepository(new Application());
        });

        // Singleton for core job board support
        $this->app->singleton(JobBoardContract::class, JobBoardSupport::class);
    }

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/job-board')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions', 'general'])
            ->loadRoutes()
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadMigrations()
            ->publishAssets();

        // Language Advanced Plugin integration
        if (defined('LANGUAGE_ADVANCED_MODULE_SCREEN_NAME')) {
            LanguageAdvancedManager::registerModule(Application::class, ['name', 'email', 'phone']);
        }

        // Dashboard menu items
        DashboardMenu::default()->beforeRetrieving(function (): void {
            DashboardMenu::make()
                ->registerItem(
                    DashboardMenuItem::make()
                        ->id('cms-plugins-job-board')
                        ->priority(430)

                        ->name('plugins/job-board::job-board.name')
                        ->icon('ti ti-briefcase')
                )
                ->registerItem(
                    DashboardMenuItem::make()
                        ->id('cms-plugins-job')
                        ->parentId('cms-plugins-job-board')
                        ->priority(430)
                        ->name('plugins/job-board::job-board.list') // Add this translation or replace with static text
                        ->icon('ti ti-clipboard') // Or any icon you want
                        ->route('job.index') // Route must exist
                ) ->registerItem(
                    DashboardMenuItem::make()
                        ->id('cms-plugins-application')
                        ->parentId('cms-plugins-job-board')
                        ->priority(431)
                        ->name('plugins/job-board::application.list')
                        ->icon('ti ti-list')
                        ->route('application.index')
                );

        });

        // Panel Section for settings
        PanelSectionManager::default()->beforeRendering(function (): void {
            PanelSectionManager::registerItem(
                SettingOthersPanelSection::class,
                fn () => PanelSectionItem::make('job-board')
                    ->setTitle(trans('Job Board'))

                    ->withPriority(150)
                    ->withDescription(trans('plugins/job-board::job.index.description'))
                    ->withRoute('job.index')
            );
        });

        // Email templates and other settings
        $this->app->booted(function (): void {
            EmailHandler::addTemplateSettings('job-board', config('plugins.job-board.email', []));
        });

        // Language Advanced Actions for job-related modules
        add_action(LANGUAGE_ADVANCED_ACTION_SAVED, function ($data, $request): void {
            if ($data::class == Application::class) {
                // Custom logic for saved applications
                // Example of handling custom fields
            }
        }, 1234, 2);
    }
}
