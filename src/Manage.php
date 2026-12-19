<?php

/**
 * @brief socialMeta, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */
declare(strict_types=1);

namespace Dotclear\Plugin\socialMeta;

use Dotclear\App;
use Dotclear\Helper\Html\Form\Checkbox;
use Dotclear\Helper\Html\Form\Details;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Input;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Note;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Single;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Form\Summary;
use Dotclear\Helper\Html\Form\Text;
use Dotclear\Helper\Html\Html;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

class Manage
{
    use TraitProcess;

    /**
     * Initializes the page.
     */
    public static function init(): bool
    {
        return self::status(My::checkContext(My::MANAGE));
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        $settings = My::settings();
        if (is_null($settings->get('active'))) {
            try {
                // Add default settings values if necessary
                $settings->put('active', false, App::blogWorkspace()::NS_BOOL, 'Active', false);
                $settings->put('on_post', true, App::blogWorkspace()::NS_BOOL, 'Add social meta on post', false);
                $settings->put('on_page', false, App::blogWorkspace()::NS_BOOL, 'Add social meta on page', false);
                $settings->put('on_other', false, App::blogWorkspace()::NS_BOOL, 'Add social meta on other contexts', false);
                $settings->put('twitter_account', '', App::blogWorkspace()::NS_STRING, 'Twitter account', false);
                $settings->put('mastodon_account', '', App::blogWorkspace()::NS_STRING, 'Mastodon account', false);
                $settings->put('facebook', true, App::blogWorkspace()::NS_BOOL, 'Insert Facebook meta', false);
                $settings->put('google', true, App::blogWorkspace()::NS_BOOL, 'Insert Google meta', false);
                $settings->put('twitter', true, App::blogWorkspace()::NS_BOOL, 'Insert Twitter meta', false);
                $settings->put('json_ld', true, App::blogWorkspace()::NS_BOOL, 'Insert JSON-LD meta', false);
                $settings->put('photo', false, App::blogWorkspace()::NS_BOOL, 'Photoblog', false);
                $settings->put('description', '', App::blogWorkspace()::NS_STRING, 'Default description', false);
                $settings->put('image', '', App::blogWorkspace()::NS_STRING, 'Default image', false);

                App::blog()->triggerBlog();
                My::redirect();
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        if ($_POST !== []) {
            try {
                // Post data helpers
                $_Bool = fn (string $name): bool => !empty($_POST[$name]);
                $_Str  = fn (string $name, string $default = ''): string => isset($_POST[$name]) && is_string($val = $_POST[$name]) ? $val : $default;

                $sm_active           = $_Bool('sm_active');
                $sm_on_post          = $_Bool('sm_on_post');
                $sm_on_page          = $_Bool('sm_on_page');
                $sm_on_other         = $_Bool('sm_on_other');
                $sm_twitter_account  = trim(Html::escapeHTML($_Str('sm_twitter_account')));
                $sm_mastodon_account = trim(Html::escapeHTML($_Str('sm_mastodon_account')));
                $sm_facebook         = $_Bool('sm_facebook');
                $sm_google           = $_Bool('sm_google');
                $sm_twitter          = $_Bool('sm_twitter');
                $sm_json_ld          = $_Bool('sm_json_ld');
                $sm_photo            = $_Bool('sm_photo');
                $sm_description      = trim(Html::escapeHTML($_Str('sm_description')));
                $sm_image            = trim(Html::escapeHTML($_Str('sm_image')));

                # Everything's fine, save options
                $settings->put('active', $sm_active, App::blogWorkspace()::NS_BOOL);
                $settings->put('on_post', $sm_on_post, App::blogWorkspace()::NS_BOOL);
                $settings->put('on_page', $sm_on_page, App::blogWorkspace()::NS_BOOL);
                $settings->put('on_other', $sm_on_other, App::blogWorkspace()::NS_BOOL);
                $settings->put('twitter_account', $sm_twitter_account, App::blogWorkspace()::NS_STRING);
                $settings->put('mastodon_account', $sm_mastodon_account, App::blogWorkspace()::NS_STRING);
                $settings->put('facebook', $sm_facebook, App::blogWorkspace()::NS_BOOL);
                $settings->put('google', $sm_google, App::blogWorkspace()::NS_BOOL);
                $settings->put('twitter', $sm_twitter, App::blogWorkspace()::NS_BOOL);
                $settings->put('json_ld', $sm_json_ld, App::blogWorkspace()::NS_BOOL);
                $settings->put('photo', $sm_photo, App::blogWorkspace()::NS_BOOL);
                $settings->put('description', $sm_description, App::blogWorkspace()::NS_STRING);
                $settings->put('image', $sm_image, App::blogWorkspace()::NS_STRING);

                App::blog()->triggerBlog();

                App::backend()->notices()->addSuccessNotice(__('Settings have been successfully updated.'));
                My::redirect();
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        $settings = My::settings();

        $sm_active           = $settings->getBool('active', false);
        $sm_on_post          = $settings->getBool('on_post', false);
        $sm_on_page          = $settings->getBool('on_page', false);
        $sm_on_other         = $settings->getBool('on_other', false);
        $sm_twitter_account  = $settings->getStr('twitter_account', false);
        $sm_mastodon_account = $settings->getStr('mastodon_account', false);
        $sm_facebook         = $settings->getBool('facebook', false);
        $sm_google           = $settings->getBool('google', false);
        $sm_twitter          = $settings->getBool('twitter', false);
        $sm_json_ld          = $settings->getBool('json_ld', false);
        $sm_photo            = $settings->getBool('photo', false);
        $sm_description      = $settings->getStr('description', false);
        $sm_image            = $settings->getStr('image', false);

        # Samples
        $open_graph = sprintf(
            Html::escapeHTML(
                '<meta property="og:type" content="website">' . "\n" .
                '<meta property="og:title" content="%s">' . "\n" .
                '<meta property="og:url" content="%s">' . "\n" .
                '<meta property="og:site_name" content="%s">' . "\n" .
                '<meta property="og:description" content="%s">' . "\n" .
                '<meta property="og:image" content="%s">' . "\n" .
                '<meta property="og:image:alt" content="%s">' . "\n" .
                '<meta property="fediverse:creator" content="%s">'
            ),
            '<mark>' . App::blog()->name() . '</mark>',
            '<mark>' . App::blog()->url() . '</mark>',
            '<mark>' . App::blog()->name() . '</mark>',
            '<mark>' . $sm_description . '</mark>',
            '<mark>' . $sm_image . '</mark>',
            '',
            '<mark>' . $sm_mastodon_account . '</mark>'
        );
        $item_prop = sprintf(
            Html::escapeHTML(
                '<meta itemprop="name" content="%s">' . "\n" .
                '<meta itemprop="description" content="%s">' . "\n" .
                '<meta itemprop="image" content="%s">'
            ),
            '<mark>' . App::blog()->name() . '</mark>',
            '<mark>' . $sm_description . '</mark>',
            '<mark>' . $sm_image . '</mark>'
        );
        $twitter_meta = sprintf(
            Html::escapeHTML(
                '<meta name="twitter:card" content="summary">' . "\n" .
                '<meta name="twitter:title" content="%s">' . "\n" .
                '<meta name="twitter:description" content="%s">' . "\n" .
                '<meta name="twitter:image" content="%s">' . "\n" .
                '<meta name="twitter:image:alt" content="">' . "\n" .
                '<meta name="twitter:site" content="%s">' . "\n" .
                '<meta name="twitter:creator" content="%s">'
            ),
            '<mark>' . App::blog()->name() . '</mark>',
            '<mark>' . $sm_description . '</mark>',
            '<mark>' . $sm_image . '</mark>',
            '<mark>' . $sm_twitter_account . '</mark>',
            '<mark>' . $sm_twitter_account . '</mark>',
        );
        $json_ld = sprintf(
            Html::escapeHTML(
                '<script type="application/ld+json">' . "\n" .
                '{' . "\n" .
                '"@context": "https://schema.org",' . "\n" .
                '"@type": "WebSite",' . "\n" .
                '"name": "%s",' . "\n" .
                '"url": "%s",' . "\n" .
                '"description": "%s",' . "\n" .
                '"inLanguage": "%s",' . "\n" .
                '"author": { "@type": "Person", "name": "%s" }' . "\n" .
                '}' . "\n" .
                '</script>'
            ),
            '<mark>' . App::blog()->name() . '</mark>',
            '<mark>' . App::blog()->url() . '</mark>',
            '<mark>' . $sm_description . '</mark>',
            '<mark>' . App::blog()->settings()->get('system')->getStr('lang') . '</mark>',
            '<mark>' . App::blog()->settings()->get('system')->getStr('editor') . '</mark>',
        );

        App::backend()->page()->openModule(
            My::name(),
            My::cssLoad('admin') . App::backend()->page()->jsConfirmClose('frmreport')
        );

        echo App::backend()->page()->breadcrumb(
            [
                Html::escapeHTML(App::blog()->name()) => '',
                __('socialMeta')                      => '',
            ]
        );
        echo App::backend()->notices()->getNotices();

        echo (new Form('frmreport'))
            ->action(App::backend()->getPageURL())
            ->method('post')
            ->fields([
                // Activation
                (new Para())
                    ->separator(' ')
                    ->items([
                        (new Checkbox('sm_active', $sm_active))
                            ->value(1),
                        (new Label(__('Active socialMeta')))
                            ->for('sm_active')
                            ->class('classic'),
                    ]),
                // Options
                (new Fieldset('sm_opt'))
                    ->legend((new Legend(__('Options'))))
                    ->class('fieldset')
                    ->fields([
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_on_post', $sm_on_post))
                                    ->value(1),
                                (new Label(__('Add social meta on posts')))
                                    ->for('sm_on_post')
                                    ->class('classic'),
                            ]),
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_on_page', $sm_on_page))
                                    ->value(1),
                                (new Label(__('Add social meta on pages')))
                                    ->for('sm_on_page')
                                    ->class('classic'),
                            ]),
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_on_other', $sm_on_other))
                                    ->value(1),
                                (new Label(__('Add social meta on other contexts (home, archive, category, tags, ...)')))
                                    ->for('sm_on_other')
                                    ->class('classic'),
                            ]),
                        (new Single('hr')),

                        // Specific Facebook/Mastodon
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_facebook', $sm_facebook))
                                    ->value(1),
                                (new Label(__('Use Open Graph (Mastodon/Facebook) social meta:')))
                                    ->for('sm_facebook')
                                    ->class('classic'),
                            ]),
                        (new Details())
                            ->class(['form-note', 'socialmeta_sample'])
                            ->summary((new Summary(__('Example of Open Graph metadata inserted into the header'))))
                            ->items([
                                (new Para('open_graph', 'pre'))
                                    ->items([
                                        (new Para(null, 'code'))
                                            ->class('language-html')
                                            ->items([
                                                (new Text(null, $open_graph)),
                                            ]),
                                    ]),
                            ]),

                        // Specific Google
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_google', $sm_google))
                                    ->value(1),
                                (new Label(__('Use Google social meta:')))
                                    ->for('sm_google')
                                    ->class('classic'),
                            ]),
                        (new Details())
                            ->class(['form-note', 'socialmeta_sample'])
                            ->summary((new Summary(__('Example of Google metadata inserted into the header'))))
                            ->items([
                                (new Para('open_graph', 'pre'))
                                    ->items([
                                        (new Para(null, 'code'))
                                            ->class('language-html')
                                            ->items([
                                                (new Text(null, $item_prop)),
                                            ]),
                                    ]),
                            ]),

                        // Specific Twitter
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_twitter', $sm_twitter))
                                    ->value(1),
                                (new Label(__('Use Twitter/X social meta:')))
                                    ->for('sm_twitter')
                                    ->class('classic'),
                            ]),
                        (new Details())
                            ->class(['form-note', 'socialmeta_sample'])
                            ->summary((new Summary(__('Example of Twitter/X metadata inserted into the header'))))
                            ->items([
                                (new Para('open_graph', 'pre'))
                                    ->items([
                                        (new Para(null, 'code'))
                                            ->class('language-html')
                                            ->items([
                                                (new Text(null, $twitter_meta)),
                                            ]),
                                    ]),
                            ]),

                        // Specific JSON-LD
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_json_ld', $sm_json_ld))
                                    ->value(1),
                                (new Label(__('Use JSON-LD social meta:')))
                                    ->for('sm_json_ld')
                                    ->class('classic'),
                            ]),
                        (new Details())
                            ->class(['form-note', 'socialmeta_sample'])
                            ->summary((new Summary(__('Example of JSON-LD metadata inserted into the header'))))
                            ->items([
                                (new Para('open_graph', 'pre'))
                                    ->items([
                                        (new Para(null, 'code'))
                                            ->class('language-html')
                                            ->items([
                                                (new Text(null, $json_ld)),
                                            ]),
                                    ]),
                            ]),
                    ]),

                // Settings
                (new Fieldset('sm_conf'))
                    ->legend((new Legend(__('Settings'))))
                    ->class('fieldset')
                    ->fields([
                        // Mastodon account
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Label(__('Mastodon account:')))
                                    ->for('sm_mastodon_account'),
                                (new Input('sm_mastodon_account'))
                                    ->value(Html::escapeHTML($sm_mastodon_account))
                                    ->size(30)
                                    ->maxlength(128)
                                    ->ariaDescribedby('prefix-mastodon_account'),
                            ]),
                        (new Note('prefix-twitter_account'))
                            ->class('form-note')
                            ->text(__('@user@mastodon_instance.ext (see your Mastodon profile)')),
                        // Twitter account
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Label(__('Twitter account:')))
                                    ->for('sm_twitter_account'),
                                (new Input('sm_twitter_account'))
                                    ->value(Html::escapeHTML($sm_twitter_account))
                                    ->size(30)
                                    ->maxlength(128)
                                    ->ariaDescribedby('prefix-twitter_account'),
                            ]),
                        (new Note('prefix-twitter_account'))
                            ->class('form-note')
                            ->text(__('With or without @ prefix.')),
                        // Photoblog
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Checkbox('sm_photo', $sm_photo))
                                    ->value(1),
                                (new Label(__('This blog is a photoblog')))
                                    ->for('sm_photo')
                                    ->class('classic')
                                    ->ariaDescribedby('summary_large_image'),
                            ]),
                        (new Note('summary_large_image'))
                            ->class('form-note')
                            ->text(__('Will use "summary_large_image" twitter card type rather than "summary", and will include the first original photo if possible rather than the medium thumbnail for post and page contexts.')),
                        // Default description
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Label(__('Default description:')))
                                    ->for('sm_description'),
                                (new Input('sm_description'))
                                    ->value(Html::escapeHTML($sm_description))
                                    ->size(80)
                                    ->maxlength(255)
                                    ->ariaDescribedby('default_description'),
                            ]),
                        (new Note('default_description'))
                            ->class('form-note')
                            ->text(__('Will be used if post (or page) have no text and for other contexts.')),
                        // Default image
                        (new Para())
                            ->separator(' ')
                            ->items([
                                (new Label(__('Default image (URL):')))
                                    ->for('sm_image'),
                                (new Input('sm_image'))
                                    ->value(Html::escapeHTML($sm_image))
                                    ->size(80)
                                    ->maxlength(255)
                                    ->ariaDescribedby('default_image'),
                            ]),
                        (new Note('default_image'))
                            ->class('form-note')
                            ->text(__('Will be used if post (or page) have no image and for other contexts.')),
                    ]),
                // Button
                (new Para())
                    ->items([
                        (new Submit('frmsave'))
                            ->accesskey('s')
                            ->value(__('Save')),
                        ...My::hiddenFields(),
                    ]),
            ])
            ->render();

        App::backend()->page()->closeModule();
    }
}
