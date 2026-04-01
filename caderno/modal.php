<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/controles/dados_caderno.php");	

//captura a supervisao do usuario se nenhum parametro foi passado ainda
$_SESSION['ID_SUPERVISAO_CADERNO'] = $_SESSION['ID_SUPERVISAO'];

mysqli_select_db($con, "CADERNO_DIGITAL");
?>

<script>
	

	$(".modal-header").on("mousedown", function(mousedownEvt) {
		var $draggable = $(this);
		var x = mousedownEvt.pageX - $draggable.offset().left,
			y = mousedownEvt.pageY - $draggable.offset().top;
		$("body").on("mousemove.draggable", function(mousemoveEvt) {
			$draggable.closest(".modal-dialog").offset({
				"left": mousemoveEvt.pageX - x,
				"top": mousemoveEvt.pageY - y
			});
		});
		$("body").one("mouseup", function() {
			$("body").off("mousemove.draggable");
		});
		$draggable.closest(".modal").one("bs.modal.hide", function() {
			$("body").off("mousemove.draggable");
		});
	});
</script>
<html>
	<div class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Modal title</h4>
      </div>
      <div class="modal-body">
        <p>One fine body&hellip;</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div>
</html>