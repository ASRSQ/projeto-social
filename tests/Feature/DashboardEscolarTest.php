<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Alunos\AlunoResource;
use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
use App\Filament\Resources\Disciplinas\DisciplinaResource;
use App\Filament\Resources\Ocorrencias\OcorrenciaResource;
use App\Filament\Resources\Professors\ProfessorResource;
use App\Filament\Resources\Turmas\TurmaResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\AutorizacoesChart;
use App\Filament\Widgets\OcorrenciasChart;
use App\Models\Aluno;
use App\Models\AutorizacaoEntrada;
use App\Models\Ocorrencia;
use App\Models\Professor;
use App\Models\Turma;
use App\Models\User;
use App\Services\PeriodoEscolar;
use App\Services\RegistroEscolar;
use App\Services\SerieEscolar;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardEscolarTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Aluno $aluno;

    private Professor $professor;

    private Turma $historica;

    private Turma $atual;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->travelTo(CarbonImmutable::parse('2025-01-02 12:00:00'));
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
        $this->professor = Professor::create(['nome' => 'Professor de teste']);
        $this->historica = Turma::create(['curso' => 'Histórica', 'serie' => 1, 'diretor_turma_id' => $this->professor->id]);
        $this->atual = Turma::create(['curso' => 'Atual', 'serie' => 2]);
        $this->aluno = Aluno::create(['nome' => 'Estudante de teste', 'matricula' => '0000001', 'turma_id' => $this->atual->id]);
    }

    private function ocorrencia(string $data, bool $legada = false): Ocorrencia
    {
        $id = DB::table('ocorrencias')->insertGetId([
            'aluno_id' => $this->aluno->id,
            'professor_id' => $this->professor->id,
            'turma_id' => $this->historica->id,
            'data_ocorrido' => $legada ? null : $data,
            'data_ocorrencia' => $legada ? $data : '2020-01-01',
            'atitude_tomada' => 'advertencia',
            'descricao_situacao' => 'Texto de teste',
            'frequencia' => 'primeira_vez',
            'medidas_sugeridas' => 'Medidas de teste',
            'encaminhamento_diretor' => 'Encaminhamento de teste',
            'gravidade' => 'leve',
            'created_at' => '2020-01-01 00:00:00',
        ]);

        return Ocorrencia::findOrFail($id);
    }

    private function autorizacao(string $data): AutorizacaoEntrada
    {
        return AutorizacaoEntrada::create([
            'aluno_id' => $this->aluno->id,
            'criado_por' => $this->admin->id,
            'hora_chegada' => '08:00',
            'motivo_atraso' => 'Texto de teste',
            'data_autorizacao' => $data,
        ]);
    }

    public function test_dashboard_and_login_render_with_localized_labels(): void
    {
        $this->get(Dashboard::getUrl())->assertOk()
            ->assertSee('Visão geral')
            ->assertSee('Alunos ativos')
            ->assertSee('Ocorrências escolares')
            ->assertSee('Autorizações de entrada')
            ->assertSee('lang="pt-BR"', false);

        $this->get(route('filament.admin.auth.profile'))->assertOk();

        auth()->logout();
        $this->get(Dashboard::getUrl())->assertRedirect(route('filament.admin.auth.login'));
        $this->get(route('filament.admin.auth.login'))->assertOk()->assertSee('Equipe escolar');
        $this->get(route('filament.admin.auth.password-reset.request'))->assertOk()->assertSee('lang="pt-BR"', false);
    }

    public function test_school_resources_render_and_keep_existing_permissions(): void
    {
        foreach ([
            AlunoResource::class,
            AutorizacaoEntradaResource::class,
            DisciplinaResource::class,
            OcorrenciaResource::class,
            ProfessorResource::class,
            TurmaResource::class,
            UserResource::class,
        ] as $recurso) {
            $this->get($recurso::getUrl())->assertOk();
        }

        foreach ([
            [AlunoResource::class, 'Identificação do aluno'],
            [ProfessorResource::class, 'Vínculos escolares'],
            [UserResource::class, 'Perfil de acesso'],
        ] as [$recurso, $secao]) {
            $this->get($recurso::getUrl('create'))->assertOk()->assertSee($secao);
        }

        $alunoUser = User::factory()->create(['role' => 'aluno', 'aluno_id' => $this->aluno->id]);
        $this->actingAs($alunoUser)->get(UserResource::getUrl())->assertForbidden();
        $this->get(Dashboard::getUrl())->assertOk()
            ->assertDontSee('Alunos ativos')
            ->assertSee('Ocorrências escolares')
            ->assertSee('Autorizações de entrada');
    }

    public function test_effective_dates_and_historical_classes_across_the_new_year(): void
    {
        $this->ocorrencia('2024-12-29', legada: true);
        $this->ocorrencia('2025-01-02');
        $this->ocorrencia('2025-01-04');
        $this->ocorrencia('2025-01-05');
        $this->autorizacao('2025-01-02');

        $series = app(SerieEscolar::class);
        $inicio = CarbonImmutable::parse('2024-12-29');
        $dados = $series->consultar(RegistroEscolar::Ocorrencias, PeriodoEscolar::Semana, $inicio, (string) $this->historica->id);

        $this->assertSame(['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'], array_column($dados, 'rotulo'));
        $this->assertSame([1, 0, 0, 0, 1, 0, 1], array_column($dados, 'total'));

        foreach ([RegistroEscolar::Ocorrencias, RegistroEscolar::Autorizacoes] as $registro) {
            $turmaSemRegistros = $registro === RegistroEscolar::Ocorrencias ? $this->atual : $this->historica;
            $this->assertSame(0, array_sum(array_column($series->consultar(
                $registro, PeriodoEscolar::Semana, $inicio, (string) $turmaSemRegistros->id,
            ), 'total')));
        }

        $indicadores = Livewire::test(Dashboard::class)->instance()->indicadores();
        $this->assertSame([1, 1, 2, 1, 1], array_column($indicadores, 2));
    }

    public function test_month_lengths_leap_day_and_annual_aggregation(): void
    {
        $this->ocorrencia('2024-02-29');
        $this->ocorrencia('2024-02-01');
        $series = app(SerieEscolar::class);

        foreach (['2024-02-01' => 29, '2025-02-01' => 28, '2025-04-01' => 30, '2025-01-01' => 31] as $data => $dias) {
            $mensal = $series->consultar(RegistroEscolar::Ocorrencias, PeriodoEscolar::Mes, CarbonImmutable::parse($data), '');
            $this->assertCount($dias, $mensal);
            $this->assertSame($dias === 29 ? 2 : 0, array_sum(array_column($mensal, 'total')));
        }

        $anual = $series->consultar(RegistroEscolar::Ocorrencias, PeriodoEscolar::Ano, CarbonImmutable::parse('2024-01-01'), '');
        $this->assertCount(12, $anual);
        $this->assertSame(2, $anual[1]['total']);
        $this->assertSame(2, array_sum(array_column($anual, 'total')));
    }

    public function test_filters_and_navigation_are_independent(): void
    {
        $this->ocorrencia('2025-01-02');
        $this->autorizacao('2025-01-02');

        $ocorrencias = Livewire::test(OcorrenciasChart::class);
        $autorizacoes = Livewire::test(AutorizacoesChart::class);
        $ocorrencias->assertSet('periodo', 'semana')->assertSee('29/12/2024 a 04/01/2025')
            ->set('periodo', 'ano')->assertDispatched('updateChartData')
            ->set('turma', (string) $this->historica->id)
            ->call('seguinte')->assertSet('deslocamento', 0)
            ->call('anterior')->assertSet('deslocamento', -1)->assertSee('Nenhum registro')
            ->call('seguinte')->assertSet('deslocamento', 0);

        $autorizacoes->assertSet('periodo', 'semana')
            ->set('turma', (string) $this->historica->id)
            ->assertDispatched('updateChartData')
            ->assertSee('Nenhum registro')
            ->set('turma', (string) $this->atual->id)
            ->assertSee('29/12/2024 a 04/01/2025');
        $ocorrencias->assertSet('periodo', 'ano')->assertSet('turma', (string) $this->historica->id);
    }

    public function test_permissions_and_invalid_filters(): void
    {
        $this->ocorrencia('2025-01-02');
        $this->autorizacao('2025-01-02');
        $dt = User::factory()->create(['role' => 'professor_dt', 'professor_id' => $this->professor->id]);

        $this->actingAs($dt);
        Livewire::test(OcorrenciasChart::class)->assertSee('Histórica')->assertDontSee('2 · Atual')
            ->set('turma', (string) $this->atual->id)->assertHasErrors('turma')
            ->set('periodo', 'dia')->assertHasErrors('periodo')
            ->set('turma', ['turma' => $this->atual->id])->assertHasErrors('turma')
            ->set('periodo', ['ano'])->assertHasErrors('periodo');
        Livewire::test(AutorizacoesChart::class)->assertSee('Nenhum registro');

        $secretaria = User::factory()->create(['role' => 'secretaria']);
        $this->actingAs($secretaria)->get(Dashboard::getUrl())->assertOk()
            ->assertDontSee('Ocorrências escolares')->assertSee('Autorizações de entrada')
            ->assertDontSee('Alunos ativos');
        Livewire::test(OcorrenciasChart::class)->assertForbidden();
    }

    public function test_existing_print_routes_render_single_and_batch_documents(): void
    {
        $ocorrencias = [$this->ocorrencia('2025-01-02')->id, $this->ocorrencia('2025-01-03')->id];
        $autorizacoes = [$this->autorizacao('2025-01-02')->id, $this->autorizacao('2025-01-03')->id];

        $this->get(route('ocorrencias.imprimir', $ocorrencias[0]))->assertOk()->assertSee('window.print', false);
        $this->get(route('ocorrencias.imprimir-lote', ['ids' => $ocorrencias]))->assertOk()->assertSee('window.print', false);
        $this->get(route('autorizacoes-entrada.imprimir', $autorizacoes[0]))->assertOk()->assertSee('window.print', false);
        $this->get(route('autorizacoes-entrada.imprimir-lote', ['ids' => $autorizacoes]))->assertOk()->assertSee('window.print', false);
    }
}
