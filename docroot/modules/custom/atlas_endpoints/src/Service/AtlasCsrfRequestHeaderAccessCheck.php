<?php

namespace Drupal\atlas_endpoints\Service;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\CsrfRequestHeaderAccessCheck;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Access protection against CSRF attacks.
 */
class AtlasCsrfRequestHeaderAccessCheck extends CsrfRequestHeaderAccessCheck {

  /**
   * Checks access.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The request object.
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The currently logged in account.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function access(Request $request, AccountInterface $account) {
    $method = $request->getMethod();

    // Read-only operations are always allowed.
    if (in_array($method, ['GET', 'HEAD', 'OPTIONS', 'TRACE'], TRUE)) {
      return AccessResult::allowed();
    }

    // This check only applies if
    // 1. the user was successfully authenticated and
    // 2. the request comes with a session cookie.
    if ($account->isAuthenticated()
      && $this->sessionConfiguration->hasSession($request)
    ) {
      $skipCsrfValidationPaths = [
        '/api/v1/pes',
      ];
      if (!in_array($request->getPathInfo(), $skipCsrfValidationPaths)) {
        if (!$request->headers->has('X-CSRF-Token')) {
          return AccessResult::forbidden()->setReason('X-CSRF-Token request header is missing')->setCacheMaxAge(0);
        }
        $csrf_token = $request->headers->get('X-CSRF-Token');
        // @todo Remove validate call using 'rest' in 8.3.
        //   Kept here for sessions active during update.
        if (
          !$this->csrfToken->validate($csrf_token, self::TOKEN_KEY)
          && !$this->csrfToken->validate($csrf_token, 'rest')
        ) {
          return AccessResult::forbidden()->setReason('X-CSRF-Token request header is invalid')->setCacheMaxAge(0);
        }
      }
    }
    // Let other access checkers decide if the request is legit.
    return AccessResult::allowed()->setCacheMaxAge(0);
  }

}
