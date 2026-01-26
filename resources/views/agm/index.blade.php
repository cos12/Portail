<x-app-layout>

  <!-- Content Wrapper. Contains page content -->
  <div >
    <!-- Content Header (Page header) -->
     
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Avis Général de Passation des Marchés</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">  
              <li class="breadcrumb-item active">Statut :<b> Nouveau AGPM</b></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
 

    <!-- Main content -->
    <section class="content">
    <form method="POST">
      <div class="row">
        <div class="col-md-8">
          <div class="card card-lightblue">
            <div class="card-header">
              <h3 class="card-title">Nouvel Avis</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Année</label>
                        <input type="text" class="form-control" placeholder="Enter ..."  name="année" value="{{ old('année') }}">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Autorité Contractante</label>
                        <input type="text" class="form-control" placeholder="Enter ..." disabled=""  name="Autorite" value="{{ old('Autorite') }}">
                      </div>
                    </div>
                  </div>

              <div class="form-group">
                <label for="inputName">Project Name</label>
                <input type="text" id="inputName" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputDescription">Contenue</label>
                <!----Test---->
                 <div class="note-toolbar card-header" role="toolbar">
                    <div class="note-btn-group btn-group note-style">
                                <div class="note-btn-group btn-group">
                                    <button type="button" class="note-btn btn btn-light btn-sm dropdown-toggle" tabindex="-1" data-toggle="dropdown" title="" aria-label="Style" data-original-title="Style"><i class="note-icon-magic"></i></button>
                                    <div class="note-dropdown-menu dropdown-menu dropdown-style" role="list" aria-label="Style">
                                        <a class="dropdown-item" href="#" data-value="p" role="listitem" aria-label="p"><p>Normal</p></a>
                                        <a class="dropdown-item" href="#" data-value="blockquote" role="listitem" aria-label="blockquote">
                                            <blockquote class="blockquote">Blockquote</blockquote>
                                        </a>
                                        <a class="dropdown-item" href="#" data-value="pre" role="listitem" aria-label="pre"><pre>Code</pre></a>
                                        <a class="dropdown-item" href="#" data-value="h1" role="listitem" aria-label="h1"><h1>Header 1</h1></a>
                                        <a class="dropdown-item" href="#" data-value="h2" role="listitem" aria-label="h2"><h2>Header 2</h2></a>
                                        <a class="dropdown-item" href="#" data-value="h3" role="listitem" aria-label="h3"><h3>Header 3</h3></a>
                                        <a class="dropdown-item" href="#" data-value="h4" role="listitem" aria-label="h4"><h4>Header 4</h4></a>
                                        <a class="dropdown-item" href="#" data-value="h5" role="listitem" aria-label="h5"><h5>Header 5</h5></a>
                                        <a class="dropdown-item" href="#" data-value="h6" role="listitem" aria-label="h6"><h6>Header 6</h6></a>
                                    </div>
                                </div>

                    </div>     
                    
                    <div class="note-btn-group btn-group note-font">
                        <button type="button" class="note-btn btn btn-light btn-sm note-btn-bold active" tabindex="-1" title="" aria-label="Bold (CTRL+B)" data-original-title="Bold (CTRL+B)"><i class="note-icon-bold"></i></button>
                        <button type="button" class="note-btn btn btn-light btn-sm note-btn-underline" tabindex="-1" title="" aria-label="Underline (CTRL+U)" data-original-title="Underline (CTRL+U)"><i class="note-icon-underline"></i></button>
                        <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Remove Font Style (CTRL+\)" data-original-title="Remove Font Style (CTRL+\)"><i class="note-icon-eraser"></i></button>
                    </div>

                    <div class="note-btn-group btn-group note-fontname">
                        <div class="note-btn-group btn-group">
                            <button type="button" class="note-btn btn btn-light btn-sm dropdown-toggle" tabindex="-1" data-toggle="dropdown" title="" aria-label="Font Family" data-original-title="Font Family"><span class="note-current-fontname" style="font-family: &quot;Segoe UI&quot;;">Segoe UI</span></button>
                            <div class="note-dropdown-menu dropdown-menu note-check dropdown-fontname" role="list" aria-label="Font Family">
                                <a class="dropdown-item" href="#" data-value="Arial" role="listitem" aria-label="Arial"><i class="note-icon-menu-check"></i> <span style="font-family: 'Arial'">Arial</span></a>
                                <a class="dropdown-item" href="#" data-value="Arial Black" role="listitem" aria-label="Arial Black"><i class="note-icon-menu-check"></i> <span style="font-family: 'Arial Black'">Arial Black</span></a>
                                <a class="dropdown-item" href="#" data-value="Comic Sans MS" role="listitem" aria-label="Comic Sans MS"><i class="note-icon-menu-check"></i> <span style="font-family: 'Comic Sans MS'">Comic Sans MS</span></a>
                                <a class="dropdown-item" href="#" data-value="Courier New" role="listitem" aria-label="Courier New"><i class="note-icon-menu-check"></i> <span style="font-family: 'Courier New'">Courier New</span></a>
                                <a class="dropdown-item" href="#" data-value="Helvetica" role="listitem" aria-label="Helvetica"><i class="note-icon-menu-check"></i> <span style="font-family: 'Helvetica'">Helvetica</span></a>
                                <a class="dropdown-item" href="#" data-value="Impact" role="listitem" aria-label="Impact"><i class="note-icon-menu-check"></i> <span style="font-family: 'Impact'">Impact</span></a>
                                <a class="dropdown-item" href="#" data-value="Tahoma" role="listitem" aria-label="Tahoma"><i class="note-icon-menu-check"></i> <span style="font-family: 'Tahoma'">Tahoma</span></a>
                                <a class="dropdown-item" href="#" data-value="Times New Roman" role="listitem" aria-label="Times New Roman"><i class="note-icon-menu-check"></i> <span style="font-family: 'Times New Roman'">Times New Roman</span></a>
                                <a class="dropdown-item" href="#" data-value="Verdana" role="listitem" aria-label="Verdana"><i class="note-icon-menu-check"></i> <span style="font-family: 'Verdana'">Verdana</span></a>
                                <a class="dropdown-item checked" href="#" data-value="Segoe UI" role="listitem" aria-label="Segoe UI"><i class="note-icon-menu-check"></i> <span style="font-family: 'Segoe UI'">Segoe UI</span></a>
                                <a class="dropdown-item" href="#" data-value="Segoe UI Emoji" role="listitem" aria-label="Segoe UI Emoji"><i class="note-icon-menu-check"></i> <span style="font-family: 'Segoe UI Emoji'">Segoe UI Emoji</span></a>
                                <a class="dropdown-item" href="#" data-value="Segoe UI Symbol" role="listitem" aria-label="Segoe UI Symbol"><i class="note-icon-menu-check"></i> <span style="font-family: 'Segoe UI Symbol'">Segoe UI Symbol</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="note-btn-group btn-group note-para">
                            <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Unordered list (CTRL+SHIFT+NUM7)" data-original-title="Unordered list (CTRL+SHIFT+NUM7)"><i class="note-icon-unorderedlist"></i></button>
                            <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Ordered list (CTRL+SHIFT+NUM8)" data-original-title="Ordered list (CTRL+SHIFT+NUM8)"><i class="note-icon-orderedlist"></i></button>
                            <div class="note-btn-group btn-group">
                                <button type="button" class="note-btn btn btn-light btn-sm dropdown-toggle" tabindex="-1" data-toggle="dropdown" title="" aria-label="Paragraph" data-original-title="Paragraph" aria-expanded="false"><i class="note-icon-align-left"></i></button>
                                <div class="note-dropdown-menu dropdown-menu" role="list" style=""><div class="note-btn-group btn-group note-align">
                                    <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Align left (CTRL+SHIFT+L)" data-original-title="Align left (CTRL+SHIFT+L)"><i class="note-icon-align-left"></i></button>
                                    <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Align center (CTRL+SHIFT+E)" data-original-title="Align center (CTRL+SHIFT+E)"><i class="note-icon-align-center"></i></button>
                                    <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Align right (CTRL+SHIFT+R)" data-original-title="Align right (CTRL+SHIFT+R)"><i class="note-icon-align-right"></i></button>
                                    <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Justify full (CTRL+SHIFT+J)" data-original-title="Justify full (CTRL+SHIFT+J)"><i class="note-icon-align-justify"></i></button>
                                </div>
                                <div class="note-btn-group btn-group note-list"><button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Outdent (CTRL+[)" data-original-title="Outdent (CTRL+[)"><i class="note-icon-align-outdent"></i></button>
                                    <button type="button" class="note-btn btn btn-light btn-sm" tabindex="-1" title="" aria-label="Indent (CTRL+])" data-original-title="Indent (CTRL+])"><i class="note-icon-align-indent"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>

                </div>

                <div class="note-editing-area">
                    <div class="note-handle">
                        <div class="note-control-selection" style="display: none;">
                            <div class="note-control-selection-bg"></div>
                            <div class="note-control-holder note-control-nw"></div>
                            <div class="note-control-holder note-control-ne"></div>
                            <div class="note-control-holder note-control-sw"></div>
                            <div class="note-control-sizing note-control-se"></div>
                            <div class="note-control-selection-info"></div>
                        </div>
                    </div>
                <!----fin---->
                <textarea id="inputDescription" class="form-control" rows="4">
                
                </textarea>
              </div>
              
             
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-4">
          <div class="card card-lightblue">
            <div class="card-header">
              <h3 class="card-title">Budget</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputEstimatedBudget">Ajouter l'AGPM</label>
                <input type="file" id="inputEstimatedBudget" class="form-control">
              </div>
              
              <div class="form-group">
                <label for="inputEstimatedDuration">Votre commentaire</label>
                <textarea id="inputDescription" class="form-control" rows="4"></textarea>
      
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <a href="#" class="btn btn-danger">Annuler</a>
          <input type="submit" value="Enregister" class="btn btn-success float-right">
        </div>
      </div>
    </form>
    </section>
    <!-- /.content -->
  
</div>
</x-app-layout>