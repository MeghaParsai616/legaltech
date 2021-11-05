<?php

namespace Drupal\create_pes_entity\Controller;

use Drupal\Core\Link;
use Drupal\Component\Utility\Xss;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Url;
use Drupal\create_pes_entity\Entity\PesEntityInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Class PesEntityController.
 *
 *  Returns responses for PES entity routes.
 */
class PesEntityController extends ControllerBase implements ContainerInjectionInterface {

  /**
   * The date formatter.
   *
   * @var \Drupal\Core\Datetime\DateFormatter
   */
  protected $dateFormatter;

  /**
   * The renderer.
   *
   * @var \Drupal\Core\Render\Renderer
   */
  protected $renderer;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    $instance = parent::create($container);
    $instance->dateFormatter = $container->get('date.formatter');
    $instance->renderer = $container->get('renderer');
    return $instance;
  }

  /**
   * Displays a PES entity revision.
   *
   * @param int $pes_revision
   *   The PES entity revision ID.
   *
   * @return array
   *   An array suitable for drupal_render().
   */
  public function revisionShow($pes_revision) {
    $pes = $this->entityTypeManager()->getStorage('pes')
      ->loadRevision($pes_revision);
    $view_builder = $this->entityTypeManager()->getViewBuilder('pes');

    return $view_builder->view($pes);
  }

  /**
   * Page title callback for a PES entity revision.
   *
   * @param int $pes_revision
   *   The PES entity revision ID.
   *
   * @return string
   *   The page title.
   */
  public function revisionPageTitle($pes_revision) {
    $pes = $this->entityTypeManager()->getStorage('pes')
      ->loadRevision($pes_revision);
    return $this->t('Revision of %title from %date', [
      '%title' => $pes->label(),
      '%date' => $this->dateFormatter->format($pes->getRevisionCreationTime()),
    ]);
  }

  /**
   * Generates an overview table of older revisions of a PES entity.
   *
   * @param \Drupal\create_pes_entity\Entity\PesEntityInterface $pes
   *   A PES entity object.
   *
   * @return array
   *   An array as expected by drupal_render().
   */
  public function revisionOverview(PesEntityInterface $pes) {
    $account = $this->currentUser();
    $pes_storage = $this->entityTypeManager()->getStorage('pes');

    $build['#title'] = $this->t('Revisions for %title', ['%title' => $pes->label()]);

    $header = [$this->t('Revision'), $this->t('Operations')];
    $revert_permission = (($account->hasPermission("revert all pes entity revisions") || $account->hasPermission('administer pes entity entities')));
    $delete_permission = (($account->hasPermission("delete all pes entity revisions") || $account->hasPermission('administer pes entity entities')));

    $rows = [];

    $vids = $pes_storage->revisionIds($pes);

    $latest_revision = TRUE;

    foreach (array_reverse($vids) as $vid) {
      /** @var \Drupal\create_pes_entity\PesEntityInterface $revision */
      $revision = $pes_storage->loadRevision($vid);
        $username = [
          '#theme' => 'username',
          '#account' => $revision->getRevisionUser(),
        ];

        // Use revision link to link to revisions that are not active.
        $date = $this->dateFormatter->format($revision->getRevisionCreationTime(), 'short');
        if ($vid != $pes->getRevisionId()) {
          // TODO: Drupal Rector Notice: Please delete the following comment after you've made any necessary changes.
          // Please manually remove the `use LinkGeneratorTrait;` statement from this class.
          $link = Link::fromTextAndUrl($date, new Url('entity.pes.revision', [
            'pes' => $pes->id(),
            'pes_revision' => $vid,
          ]));
        }
        else {
          // TODO: Drupal Rector Notice: Please delete the following comment after you've made any necessary changes.
          // Please confirm that `$pes` is an instance of `\Drupal\Core\Entity\EntityInterface`. Only the method name and not the class name was checked for this replacement, so this may be a false positive.
          $link = $pes->toLink($date)->toString();
        }

        $row = [];
        $column = [
          'data' => [
            '#type' => 'inline_template',
            '#template' => '{% trans %}{{ date }} by {{ username }}{% endtrans %}{% if message %}<p class="revision-log">{{ message }}</p>{% endif %}',
            '#context' => [
              'date' => $link,
              'username' => $this->renderer->renderPlain($username),
              'message' => [
                '#markup' => $revision->getRevisionLogMessage(),
                '#allowed_tags' => Xss::getHtmlTagList(),
              ],
            ],
          ],
        ];
        $row[] = $column;

        if ($latest_revision) {
          $row[] = [
            'data' => [
              '#prefix' => '<em>',
              '#markup' => $this->t('Current revision'),
              '#suffix' => '</em>',
            ],
          ];
          foreach ($row as &$current) {
            $current['class'] = ['revision-current'];
          }
          $latest_revision = FALSE;
        }
        else {
          $links = [];
          if ($revert_permission) {
            $links['revert'] = [
              'title' => $this->t('Revert'),
              'url' => Url::fromRoute('entity.pes.revision_revert', [
                'pes' => $pes->id(),
                'pes_revision' => $vid,
              ]),
            ];
          }

          if ($delete_permission) {
            $links['delete'] = [
              'title' => $this->t('Delete'),
              'url' => Url::fromRoute('entity.pes.revision_delete', [
                'pes' => $pes->id(),
                'pes_revision' => $vid,
              ]),
            ];
          }

          $row[] = [
            'data' => [
              '#type' => 'operations',
              '#links' => $links,
            ],
          ];
        }

        $rows[] = $row;
    }

    $build['pes_revisions_table'] = [
      '#theme' => 'table',
      '#rows' => $rows,
      '#header' => $header,
    ];

    return $build;
  }

}
