<?php
/**
 * 404ページを返すコントローラ。
 * routes.php の _404_ から呼ばれる。
 */
class Controller_Welcome extends Controller
{
	/**
	 * The 404 action for the application.
	 *
	 * @access  public
	 * @return  Response
	 */
	public function action_404()
	{
		// Controller_Base を通らないので、ここでもヘッダを付ける
		return Response::forge(Presenter::forge('welcome/404'), 404, array(
			'X-Frame-Options' => 'DENY',
		));
	}
}
