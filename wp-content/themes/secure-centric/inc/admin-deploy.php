<?php
/**
 * WordPress Admin: Deploy Staging to Live
 *
 * Provides a dedicated WP Admin page to pull the staging branch,
 * merge `staging` into `main`, trigger live deployment, and display
 * detailed merge/conflict logs directly below the deploy button.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SC_DEPLOY_STAGING_DIR', '/var/www/secure-centric-staging' );
define( 'SC_DEPLOY_LIVE_DIR', '/var/www/secure-centric' );
define( 'SC_DEPLOY_LOG_OPTION', 'sc_last_deploy_log' );

/**
 * Register the "Deploy to Live" admin menu page.
 */
function sc_register_deploy_admin_page() {
    add_menu_page(
        'Deploy Staging to Live',
        'Deploy to Live',
        'manage_options',
        'sc-deploy-to-live',
        'sc_render_deploy_admin_page',
        'dashicons-cloud-upload',
        80
    );
}
add_action( 'admin_menu', 'sc_register_deploy_admin_page' );

/**
 * Show an environment indicator pill in the WP Admin Bar.
 */
function sc_admin_bar_env_badge( $wp_admin_bar ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $env = function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';
    $is_staging = ( 'staging' === $env || false !== strpos( home_url(), 'nip.io' ) );

    $wp_admin_bar->add_node(
        array(
            'id'    => 'sc-env-badge',
            'title' => $is_staging
                ? '<span style="background:#D97706;color:#fff;padding:2px 8px;border-radius:4px;font-weight:700;font-size:11px;">STAGING</span>'
                : '<span style="background:#059669;color:#fff;padding:2px 8px;border-radius:4px;font-weight:700;font-size:11px;">LIVE</span>',
            'href'  => admin_url( 'admin.php?page=sc-deploy-to-live' ),
        )
    );
}
add_action( 'admin_bar_menu', 'sc_admin_bar_env_badge', 100 );

/**
 * Run a shell command in a target directory and return [code, output].
 *
 * @param string $cmd Command to execute.
 * @return array{code:int, output:string}
 */
function sc_deploy_run_cmd( $cmd ) {
    $output = array();
    $code   = 0;
    exec( $cmd . ' 2>&1', $output, $code );
    return array(
        'code'   => (int) $code,
        'output' => implode( "\n", $output ),
    );
}

/**
 * Build a git command with safe.directory configured.
 *
 * @param string $dir Repo directory.
 * @param string $git_args Git subcommand and arguments.
 * @return string
 */
function sc_deploy_git_cmd( $dir, $git_args ) {
    return sprintf(
        'git -c safe.directory=%s -C %s %s',
        escapeshellarg( $dir ),
        escapeshellarg( $dir ),
        $git_args
    );
}

/**
 * Ensure git user identity is configured in the repo for merge commits.
 *
 * @param string $dir Repo directory.
 */
function sc_deploy_ensure_git_identity( $dir ) {
    $name = sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'config user.name' ) );
    if ( '' === trim( $name['output'] ) ) {
        sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'config user.name "Secure-Centric Deploy"' ) );
    }
    $email = sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'config user.email' ) );
    if ( '' === trim( $email['output'] ) ) {
        sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'config user.email "deploy@secure-centric.com"' ) );
    }
}

/**
 * Pull latest `staging` branch into the Staging directory.
 *
 * @return array{status:string, summary:string, log:string, time:string, user:string}
 */
function sc_execute_pull_staging() {
    $lines = array();
    $user  = wp_get_current_user();
    $actor = $user && $user->user_login ? $user->user_login : 'admin';
    $dir   = is_dir( SC_DEPLOY_STAGING_DIR . '/.git' ) ? SC_DEPLOY_STAGING_DIR : ABSPATH;

    $lines[] = '=== PULLING LATEST STAGING BRANCH ===';
    $lines[] = 'Directory: ' . $dir;

    $fetch = sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'fetch origin' ) );
    $lines[] = '$ git fetch origin';
    if ( '' !== trim( $fetch['output'] ) ) {
        $lines[] = $fetch['output'];
    }

    $checkout = sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'checkout staging' ) );
    $lines[]  = '$ git checkout staging';
    if ( '' !== trim( $checkout['output'] ) ) {
        $lines[] = $checkout['output'];
    }

    $pull    = sc_deploy_run_cmd( sc_deploy_git_cmd( $dir, 'pull origin staging' ) );
    $lines[] = '$ git pull origin staging';
    $lines[] = $pull['output'];

    if ( 0 !== $pull['code'] ) {
        $result = array(
            'status'  => 'error',
            'summary' => 'Failed to pull staging branch. Check the log below for details.',
            'log'     => implode( "\n", $lines ),
            'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
            'user'    => $actor,
        );
        update_option( SC_DEPLOY_LOG_OPTION, $result, false );
        return $result;
    }

    // Clear staging cache
    sc_deploy_clear_site_caches( $dir, $lines );

    $result = array(
        'status'  => 'success',
        'summary' => 'Staging branch pulled and staging caches cleared.',
        'log'     => implode( "\n", $lines ),
        'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
        'user'    => $actor,
    );
    update_option( SC_DEPLOY_LOG_OPTION, $result, false );
    return $result;
}

/**
 * Clear WP Fastest Cache & object cache for a given WordPress root directory.
 *
 * @param string $wp_dir WordPress root path.
 * @param array  $lines  Log lines passed by reference.
 */
function sc_deploy_clear_site_caches( $wp_dir, &$lines ) {
    $cache_dirs = array(
        rtrim( $wp_dir, '/' ) . '/wp-content/cache/wpfc-minified',
        rtrim( $wp_dir, '/' ) . '/wp-content/cache/all',
    );
    foreach ( $cache_dirs as $cdir ) {
        if ( is_dir( $cdir ) ) {
            $rm = sc_deploy_run_cmd( 'rm -rf ' . escapeshellarg( $cdir ) . '/*' );
            $lines[] = '$ rm -rf ' . $cdir . '/* (exit ' . $rm['code'] . ')';
        }
    }
    $wpfc = sc_deploy_run_cmd( 'wp fastest-cache clear all --path=' . escapeshellarg( $wp_dir ) );
    if ( '' !== trim( $wpfc['output'] ) ) {
        $lines[] = '$ wp fastest-cache clear all -> ' . trim( $wpfc['output'] );
    }
    $flush = sc_deploy_run_cmd( 'wp cache flush --path=' . escapeshellarg( $wp_dir ) );
    if ( '' !== trim( $flush['output'] ) ) {
        $lines[] = '$ wp cache flush -> ' . trim( $flush['output'] );
    }
}

/**
 * Merge `staging` branch into `main` and deploy to Live.
 * Aborts safely if any merge conflict occurs and logs full details.
 *
 * @return array{status:string, summary:string, log:string, time:string, user:string}
 */
function sc_execute_staging_to_live_deploy() {
    $lines = array();
    $user  = wp_get_current_user();
    $actor = $user && $user->user_login ? $user->user_login : 'admin';

    $staging_dir = SC_DEPLOY_STAGING_DIR;
    $live_dir    = SC_DEPLOY_LIVE_DIR;

    if ( ! is_dir( $live_dir . '/.git' ) ) {
        $result = array(
            'status'  => 'error',
            'summary' => 'Live repository not found at ' . $live_dir,
            'log'     => 'Error: ' . $live_dir . ' is not a git repository.',
            'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
            'user'    => $actor,
        );
        update_option( SC_DEPLOY_LOG_OPTION, $result, false );
        return $result;
    }

    $lines[] = '=== DEPLOYING STAGING -> LIVE ===';
    $lines[] = 'Triggered by: ' . $actor . ' at ' . gmdate( 'Y-m-d H:i:s' ) . ' UTC';

    // 1. Pull latest staging in staging repo first (if present)
    if ( is_dir( $staging_dir . '/.git' ) ) {
        $lines[] = '';
        $lines[] = '--- Step 1: Syncing Staging Branch ---';
        $st_fetch = sc_deploy_run_cmd( sc_deploy_git_cmd( $staging_dir, 'fetch origin' ) );
        $lines[]  = '$ git -C staging fetch origin';
        if ( '' !== trim( $st_fetch['output'] ) ) {
            $lines[] = $st_fetch['output'];
        }
        $st_pull = sc_deploy_run_cmd( sc_deploy_git_cmd( $staging_dir, 'pull origin staging' ) );
        $lines[] = '$ git -C staging pull origin staging';
        if ( '' !== trim( $st_pull['output'] ) ) {
            $lines[] = $st_pull['output'];
        }
    }

    // 2. Prepare Live repo on main
    $lines[] = '';
    $lines[] = '--- Step 2: Preparing Live Repository (main) ---';
    sc_deploy_ensure_git_identity( $live_dir );

    // Stash any tracked local modifications on Live (e.g. .htaccess modified by cache plugin)
    $stashed = false;
    $dirty   = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'status --porcelain -uno' ) );
    if ( '' !== trim( $dirty['output'] ) ) {
        $lines[] = 'Found tracked local changes on Live (auto-stashing before merge):';
        $lines[] = $dirty['output'];
        $stash   = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'stash push -m "auto-pre-deploy-' . time() . '"' ) );
        $lines[] = $stash['output'];
        $stashed = ( 0 === $stash['code'] );
    }

    $co_main = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'checkout main' ) );
    if ( 0 !== $co_main['code'] ) {
        $lines[] = '$ git checkout main (FAILED)';
        $lines[] = $co_main['output'];
        if ( $stashed ) {
            sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'stash pop' ) );
        }
        $result = array(
            'status'  => 'error',
            'summary' => 'Could not switch Live repo to main branch.',
            'log'     => implode( "\n", $lines ),
            'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
            'user'    => $actor,
        );
        update_option( SC_DEPLOY_LOG_OPTION, $result, false );
        return $result;
    }

    $fetch_origin = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'fetch origin' ) );
    $lines[]      = '$ git -C live fetch origin';
    if ( '' !== trim( $fetch_origin['output'] ) ) {
        $lines[] = $fetch_origin['output'];
    }

    // Determine merge source: origin/staging (preferred) or local staging repo
    $merge_ref = 'origin/staging';
    if ( is_dir( $staging_dir . '/.git' ) ) {
        sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'fetch ' . escapeshellarg( $staging_dir ) . ' staging:refs/remotes/staging-local/staging' ) );
        $check_origin = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'rev-parse --verify origin/staging' ) );
        if ( 0 !== $check_origin['code'] ) {
            $merge_ref = 'refs/remotes/staging-local/staging';
        }
    }

    // 3. Merge staging -> main
    $lines[] = '';
    $lines[] = '--- Step 3: Merging ' . $merge_ref . ' into main ---';
    $merge_cmd = sc_deploy_git_cmd(
        $live_dir,
        'merge --no-ff ' . escapeshellarg( $merge_ref ) . ' -m ' . escapeshellarg( 'Deploy staging to main (triggered by ' . $actor . ')' )
    );
    $merge_res = sc_deploy_run_cmd( $merge_cmd );
    $lines[]   = '$ git merge --no-ff ' . $merge_ref;
    $lines[]   = $merge_res['output'];

    if ( 0 !== $merge_res['code'] ) {
        // Merge conflict or failure — abort cleanly!
        $conflicts = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'diff --name-only --diff-filter=U' ) );
        $lines[]   = '';
        $lines[]   = '!!! MERGE CONFLICT / ERROR DETECTED !!!';
        if ( '' !== trim( $conflicts['output'] ) ) {
            $lines[] = 'Conflicting files:';
            $lines[] = $conflicts['output'];
        }
        $abort   = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'merge --abort' ) );
        $lines[] = '$ git merge --abort -> ' . ( '' !== trim( $abort['output'] ) ? $abort['output'] : 'Aborted cleanly, Live site unchanged.' );

        if ( $stashed ) {
            $pop     = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'stash pop' ) );
            $lines[] = '$ git stash pop -> ' . $pop['output'];
        }

        $result = array(
            'status'  => 'conflict',
            'summary' => 'Merge conflict detected while merging ' . $merge_ref . ' into main. Merge was safely aborted — Live site was NOT modified.',
            'log'     => implode( "\n", $lines ),
            'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
            'user'    => $actor,
        );
        update_option( SC_DEPLOY_LOG_OPTION, $result, false );
        return $result;
    }

    if ( $stashed ) {
        $pop     = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'stash pop' ) );
        $lines[] = '$ git stash pop';
        if ( '' !== trim( $pop['output'] ) ) {
            $lines[] = $pop['output'];
        }
    }

    // 4. Optional push main back to origin if credentials are configured
    $lines[] = '';
    $lines[] = '--- Step 4: Syncing Remote & Purging Live Caches ---';
    $push    = sc_deploy_run_cmd( 'GIT_TERMINAL_PROMPT=0 ' . sc_deploy_git_cmd( $live_dir, 'push origin main' ) );
    if ( 0 === $push['code'] ) {
        $lines[] = '$ git push origin main -> Success';
    } else {
        $lines[] = '$ git push origin main -> Skipped (no write token on VPS; Live server files are updated).';
    }

    // 5. Clear Live Caches
    sc_deploy_clear_site_caches( $live_dir, $lines );

    $head_info = sc_deploy_run_cmd( sc_deploy_git_cmd( $live_dir, 'log -n 1 --oneline' ) );
    $lines[]   = '';
    $lines[]   = 'LIVE HEAD: ' . trim( $head_info['output'] );
    $lines[]   = '=== DEPLOYMENT COMPLETE ===';

    $result = array(
        'status'  => 'success',
        'summary' => 'Successfully merged staging into main and deployed to Live!',
        'log'     => implode( "\n", $lines ),
        'time'    => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
        'user'    => $actor,
    );
    update_option( SC_DEPLOY_LOG_OPTION, $result, false );
    return $result;
}

/**
 * Render the "Deploy to Live" admin page.
 */
function sc_render_deploy_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Unauthorized' );
    }

    $action_result = null;
    if ( isset( $_POST['sc_deploy_action'] ) && check_admin_referer( 'sc_deploy_nonce_action', 'sc_deploy_nonce' ) ) {
        $action = sanitize_text_field( wp_unslash( $_POST['sc_deploy_action'] ) );
        if ( 'deploy_live' === $action ) {
            $action_result = sc_execute_staging_to_live_deploy();
        } elseif ( 'pull_staging' === $action ) {
            $action_result = sc_execute_pull_staging();
        }
    }

    $last_log = $action_result ? $action_result : get_option( SC_DEPLOY_LOG_OPTION, null );

    // Gather live & staging git info
    $live_head    = sc_deploy_run_cmd( sc_deploy_git_cmd( SC_DEPLOY_LIVE_DIR, 'log -n 1 --format="%h — %s (%cr)"' ) );
    $staging_head = is_dir( SC_DEPLOY_STAGING_DIR . '/.git' )
        ? sc_deploy_run_cmd( sc_deploy_git_cmd( SC_DEPLOY_STAGING_DIR, 'log -n 1 --format="%h — %s (%cr)"' ) )
        : array( 'code' => 1, 'output' => 'Staging directory not found' );

    sc_deploy_run_cmd( sc_deploy_git_cmd( SC_DEPLOY_LIVE_DIR, 'fetch origin' ) );
    $pending_commits = sc_deploy_run_cmd( sc_deploy_git_cmd( SC_DEPLOY_LIVE_DIR, 'log main..origin/staging --oneline' ) );

    $env        = function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';
    $is_staging = ( 'staging' === $env || false !== strpos( home_url(), 'nip.io' ) );
    ?>
    <div class="wrap" style="max-width: 960px;">
        <h1 style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <span class="dashicons dashicons-cloud-upload" style="font-size:28px;width:28px;height:28px;color:#2F5BFF;"></span>
            Deploy Staging to Live
            <span style="font-size:12px;font-weight:700;padding:3px 10px;border-radius:999px;color:#fff;background:<?php echo $is_staging ? '#D97706' : '#059669'; ?>;">
                Current Site: <?php echo $is_staging ? 'STAGING' : 'LIVE'; ?>
            </span>
        </h1>
        <p style="color:#475569;margin-bottom:20px;">
            Workflow: New code is pulled into the <code>staging</code> branch on the test server first. Once verified, click <strong>Deploy Staging to Live</strong> below to merge <code>staging</code> into <code>main</code> and update the live site.
        </p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
            <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:16px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#D97706;margin-bottom:6px;">
                    Staging Environment (<code>staging</code> branch)
                </div>
                <div style="font-size:13px;color:#0f172a;font-weight:600;margin-bottom:6px;">
                    URL: <a href="http://staging.82.180.163.13.nip.io" target="_blank" rel="noopener">staging.82.180.163.13.nip.io</a>
                </div>
                <div style="font-size:12px;color:#475569;font-family:monospace;background:#f8fafc;padding:8px;border-radius:4px;">
                    <?php echo esc_html( trim( $staging_head['output'] ) ?: 'N/A' ); ?>
                </div>
            </div>

            <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:16px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#059669;margin-bottom:6px;">
                    Live Production (<code>main</code> branch)
                </div>
                <div style="font-size:13px;color:#0f172a;font-weight:600;margin-bottom:6px;">
                    URL: <a href="https://secure-centric.com" target="_blank" rel="noopener">https://secure-centric.com</a>
                </div>
                <div style="font-size:12px;color:#475569;font-family:monospace;background:#f8fafc;padding:8px;border-radius:4px;">
                    <?php echo esc_html( trim( $live_head['output'] ) ?: 'N/A' ); ?>
                </div>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:20px;margin-bottom:20px;">
            <h2 style="margin-top:0;font-size:15px;">Pending Commits on <code>staging</code> not yet in <code>main</code></h2>
            <?php if ( '' !== trim( $pending_commits['output'] ) ) : ?>
                <pre style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;padding:12px;font-size:12px;max-height:180px;overflow:auto;margin-bottom:16px;"><?php echo esc_html( $pending_commits['output'] ); ?></pre>
            <?php else : ?>
                <p style="color:#059669;font-weight:600;margin-bottom:16px;">
                    &#10003; Live <code>main</code> is up to date with <code>origin/staging</code>.
                </p>
            <?php endif; ?>

            <form method="post" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                <?php wp_nonce_field( 'sc_deploy_nonce_action', 'sc_deploy_nonce' ); ?>
                <button type="submit" name="sc_deploy_action" value="deploy_live" class="button button-primary button-hero" style="background:#2F5BFF;border-color:#2F5BFF;" onclick="return confirm('Merge staging into main and deploy to Live?');">
                    Deploy Staging to Live
                </button>
                <button type="submit" name="sc_deploy_action" value="pull_staging" class="button button-secondary button-hero">
                    Pull Latest Staging Branch
                </button>
            </form>
        </div>

        <?php if ( is_array( $last_log ) && ! empty( $last_log['log'] ) ) : ?>
            <?php
            $status       = isset( $last_log['status'] ) ? $last_log['status'] : 'info';
            $border_color = 'conflict' === $status || 'error' === $status ? '#DC2626' : '#059669';
            $bg_color     = 'conflict' === $status || 'error' === $status ? '#FEF2F2' : '#ECFDF5';
            $title_color  = 'conflict' === $status || 'error' === $status ? '#991B1B' : '#065F46';
            ?>
            <div style="background:#fff;border:1px solid <?php echo esc_attr( $border_color ); ?>;border-radius:8px;overflow:hidden;">
                <div style="background:<?php echo esc_attr( $bg_color ); ?>;padding:14px 18px;border-bottom:1px solid <?php echo esc_attr( $border_color ); ?>;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <strong style="color:<?php echo esc_attr( $title_color ); ?>;font-size:14px;">
                        <?php echo esc_html( $last_log['summary'] ); ?>
                    </strong>
                    <span style="font-size:12px;color:#475569;">
                        <?php echo esc_html( ( $last_log['time'] ?? '' ) . ' • by ' . ( $last_log['user'] ?? 'admin' ) ); ?>
                    </span>
                </div>
                <pre style="margin:0;padding:16px 18px;background:#0F172A;color:#E2E8F0;font-size:12px;line-height:1.6;max-height:420px;overflow:auto;white-space:pre-wrap;word-break:break-word;"><?php echo esc_html( $last_log['log'] ); ?></pre>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
