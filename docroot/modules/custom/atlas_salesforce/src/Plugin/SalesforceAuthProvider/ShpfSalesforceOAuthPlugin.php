<?php

namespace Drupal\atlas_salesforce\Plugin\SalesforceAuthProvider;

use Drupal\salesforce_oauth\Plugin\SalesforceAuthProvider\SalesforceOAuthPlugin;
use OAuth\Common\Token\TokenInterface;
use OAuth\OAuth2\Service\AbstractService;

/**
 * Salesforce OAuth user-agent flow auth provider plugin.
 *
 * @Plugin(
 *   id = "atlas_salesforce_oauth",
 *   label = @Translation("Salesforce OAuth User-Agent (Shatterproof ATLAS)"),
 *   credentials_class = "\Drupal\salesforce_oauth\Consumer\SalesforceOAuthCredentials"
 * )
 */
class ShpfSalesforceOAuthPlugin extends SalesforceOAuthPlugin {

  /**
   * {@inheritdoc}
   */
  public function refreshAccessToken(TokenInterface $token)
  {
    // Keep the current refresh token around in case we don't get a new one.
    $refreshToken = $token->getRefreshToken();

    $token = AbstractService::refreshAccessToken($token);

    $newRefreshToken = $token->getRefreshToken();
    if (empty($newRefreshToken)) {
      $token->setRefreshToken($refreshToken);
    }

    $this->storage->storeAccessToken($this->service(), $token);

    return $token;
  }

}
