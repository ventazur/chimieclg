<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/* --------------------------------------------------------------------
 *
 * EXAMEN
 *
 * --------------------------------------------------------------------
 *
 * Calcul de l'heure de fin d'une evaluation, avec temps supplementaire.
 * Le calcul se fait entierement cote client (voir examen_view.php).
 *
 * -------------------------------------------------------------------- */

class Examen extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->current_controller = strtolower(__CLASS__);
	}

	public function index()
	{
		$this->load->view('commons/header_view', $this->data);
		$this->load->view('commons/nav_view', $this->data);
		$this->load->view('examen/examen_view', $this->data);
		$this->load->view('commons/footer_view');
	}
}

/* End of file Examen.php */
/* Location: ./application/controllers/Examen.php */
