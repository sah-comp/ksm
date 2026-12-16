<?php
/**
 * KSM.
 *
 * @package KSM
 * @subpackage Controller
 * @author $Author$
 * @version $Id$
 */

/**
 * Techmech(revision) controller.
 *
 * @package KSM
 * @subpackage Controller
 * @version $Id$
 */
class Controller_Techmech extends Controller_Scaffold
{
    /**
     * Holds the default template.
     *
     * @var string
     */
    public $template = 'techmech/index';

    /**
     * Holds the javascripts to load on this page.
     *
     * @var array
     */
    public $javascripts = [];

    /**
     * Holds the users.
     *
     * @var array
     */
    public $users = [];

    /**
     * Holds the currentrecord.
     *
     * @var array
     */
    public $record = null;

    /**
     * Holds the records.
     *
     * @var array
     */
    public $records = [];

    /**
    * Constructor
    *
    * @param string $base_url for scaffold links and redirects
    * @param string $type of the bean to scaffold
    * @param int (optional) $id of the bean to handle
    */
    public function __construct($base_url, $type, $id = null)
    {
        session_start();
        Auth::check();
        //$this->record = R::dispense('revision');
        //$this->actions = $this->record->getActions();
        $this->users = R::findAll('user');
    }

    /*
     * Index.
     *
     * @param string $layout
     * @param int $page
     * @param int $order
     * @param int $dir
     */
    public function index($layout = null, $page = null, $order = null, $dir = null)
    {
        $this->action = 'index';
        if (Flight::request()->method == 'POST') {
            if (! Security::validateCSRFToken(Flight::request()->data->token)) {
                $this->redirect("/logout");
                exit();
            }
            if (Flight::request()->data->submit == I18n::__('action-1')) {
                $this->redirect("/techmech"); // I never get there, PDF download needs exit
            }
            
        }
        /*
        $this->records = $this->record->getConfirmedUndone();
        $_SESSION['service']['appointments'] = count($this->records);
        $_SESSION['service']['updated'] = $this->record->getLastUpdated();
        */
        $this->render();
    }

    /**
     * Renders the techmech page.
     */
    protected function render()
    {
        //Flight::render('shared/notification', [], 'notification');
        //
        Flight::render($this->template, [
            'title' => I18n::__("techmech_head_title"),
            //'actions' => $this->actions,
            //'current_action' => $this->action,
            //'records' => $this->records,
            'users' => $this->users
        ]);
    }
}
