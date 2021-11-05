<?php

namespace Drupal\create_facility_entity\Controller;

use Drupal\Core\Link;
use Drupal\Component\Utility\Xss;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Url;
use Drupal\create_facility_entity\Entity\FacilityEntityInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Class FacilityEntityController.
 *
 *  Returns responses for Facility entity routes.
 */
class FacilityEntityController extends ControllerBase implements ContainerInjectionInterface {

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
   * Displays a Facility entity revision.
   *
   * @param int $facility_entity_revision
   *   The Facility entity revision ID.
   *
   * @return array
   *   An array suitable for drupal_render().
   */
  public function revisionShow($facility_entity_revision) {
    $facility_entity = $this->entityTypeManager()->getStorage('facility_entity')
      ->loadRevision($facility_entity_revision);
    $view_builder = $this->entityTypeManager()->getViewBuilder('facility_entity');

    return $view_builder->view($facility_entity);
  }

  /**
   * Page title callback for a Facility entity revision.
   *
   * @param int $facility_entity_revision
   *   The Facility entity revision ID.
   *
   * @return string
   *   The page title.
   */
  public function revisionPageTitle($facility_entity_revision) {
    $facility_entity = $this->entityTypeManager()->getStorage('facility_entity')
      ->loadRevision($facility_entity_revision);
    return $this->t('Revision of %title from %date', [
      '%title' => $facility_entity->label(),
      '%date' => $this->dateFormatter->format($facility_entity->getRevisionCreationTime()),
    ]);
  }

  /**
   * Generates an overview table of older revisions of a Facility entity.
   *
   * @param \Drupal\create_facility_entity\Entity\FacilityEntityInterface $facility_entity
   *   A Facility entity object.
   *
   * @return array
   *   An array as expected by drupal_render().
   */
  public function revisionOverview(FacilityEntityInterface $facility_entity) {
    $account = $this->currentUser();
    $facility_entity_storage = $this->entityTypeManager()->getStorage('facility_entity');

    $build['#title'] = $this->t('Revisions for %title', ['%title' => $facility_entity->label()]);

    $header = [$this->t('Revision'), $this->t('Operations')];
    $revert_permission = (($account->hasPermission("revert all facility entity revisions") || $account->hasPermission('administer facility entity entities')));
    $delete_permission = (($account->hasPermission("delete all facility entity revisions") || $account->hasPermission('administer facility entity entities')));

    $rows = [];

    $vids = $facility_entity_storage->revisionIds($facility_entity);

    $latest_revision = TRUE;

    foreach (array_reverse($vids) as $vid) {
      /** @var \Drupal\create_facility_entity\FacilityEntityInterface $revision */
      $revision = $facility_entity_storage->loadRevision($vid);
        $username = [
          '#theme' => 'username',
          '#account' => $revision->getRevisionUser(),
        ];

        // Use revision link to link to revisions that are not active.
        $date = $this->dateFormatter->format($revision->getRevisionCreationTime(), 'short');
        if ($vid != $facility_entity->getRevisionId()) {
          // TODO: Drupal Rector Notice: Please delete the following comment after you've made any necessary changes.
          // Please manually remove the `use LinkGeneratorTrait;` statement from this class.
          $link = Link::fromTextAndUrl($date, new Url('entity.facility_entity.revision', [
            'facility_entity' => $facility_entity->id(),
            'facility_entity_revision' => $vid,
          ]));
        }
        else {
          // TODO: Drupal Rector Notice: Please delete the following comment after you've made any necessary changes.
          // Please confirm that `$facility_entity` is an instance of `\Drupal\Core\Entity\EntityInterface`. Only the method name and not the class name was checked for this replacement, so this may be a false positive.
          $link = $facility_entity->toLink($date)->toString();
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
              'url' => Url::fromRoute('entity.facility_entity.revision_revert', [
                'facility_entity' => $facility_entity->id(),
                'facility_entity_revision' => $vid,
              ]),
            ];
          }

          if ($delete_permission) {
            $links['delete'] = [
              'title' => $this->t('Delete'),
              'url' => Url::fromRoute('entity.facility_entity.revision_delete', [
                'facility_entity' => $facility_entity->id(),
                'facility_entity_revision' => $vid,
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

    $build['facility_entity_revisions_table'] = [
      '#theme' => 'table',
      '#rows' => $rows,
      '#header' => $header,
    ];

    return $build;
  }

}
