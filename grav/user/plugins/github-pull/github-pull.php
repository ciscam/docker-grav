<?php
namespace Grav\Plugin;

use Composer\Autoload\ClassLoader;
use Grav\Common\Plugin;
use Grav\Common\Page\Collection;
use Grav\Common\Uri;
use Symfony\Component\Process\Process;

/**
 * Class GithubPullPlugin
 * @package Grav\Plugin
 */
class GithubPullPlugin extends Plugin
{
    /**
     * @return array
     *
     * The getSubscribedEvents() gives the core a list of events
     *     that the plugin wants to listen to. The key of each
     *     array section is the event that the plugin listens to
     *     and the value (in the form of an array) contains the
     *     callable (or function) as well as the priority. The
     *     higher the number the higher the priority.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => [
                // Uncomment following line when plugin requires Grav < 1.7
                // ['autoload', 100000],
                ['onPluginsInitialized', 0]
            ]
        ];
    }

    /**
     * Composer autoload
     *
     * @return ClassLoader
     */
    public function autoload(): ClassLoader
    {
        return require __DIR__ . '/vendor/autoload.php';
    }

    /**
     * Initialize the plugin
     */
    public function onPluginsInitialized(): void
    {
        // Don't proceed if we are in the admin plugin
        if ($this->isAdmin()) {
            return;
        }

        // Enable the main events we are interested in
        $this->enable([
            // Put your main events here
        ]);

        /** @var Uri $uri */
        $uri = $this->grav['uri'];
        $config = $this->config();

        $route = $config['route'] ?? null;
        if ($route && $route == $uri->path()) {
            $this->enable([
                'onPageInitialized' => ['onPageInitialized', 0]
            ]);
        }
    }

    public function onPageInitialized(): void
    {
        $repoPath = getenv('GIT_REPO_PATH') ?: '/var/www/html';
        $branch = getenv('GIT_BRANCH') ?: 'master';
        $lastFile = "{$repoPath}/.last_pull";

        $output = '';
        $updated = false;

        if (isset($_GET['run'])) {
            // $process = Process::fromShellCommandline("cd {$repoPath} && git fetch origin {$branch} && git pull origin {$branch}");
            $process = Process::fromShellCommandline("git status");
            $process->run();
            $output = $process->getOutput() ?: $process->getErrorOutput();
            $updated = true;
            file_put_contents($lastFile, date('Y-m-d H:i:s'));
        }

        $lastPull = file_exists($lastFile) ? trim(file_get_contents($lastFile)) : 'Never';

        echo "<html><body style='font-family: monospace;'>";
        echo "<h2>Git Update</h2>";
        echo "<p>Repository path: {$repoPath}</p>";
        echo "<p>Last pull: {$lastPull}</p>";
        echo "<form method='get'><button name='run' value='1'>Run git pull</button></form>";

        if ($updated) {
            echo "<pre>{$output}</pre>";
        }

        echo "</body></html>";
        exit;
    }
}
