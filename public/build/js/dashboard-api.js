(function () {
  'use strict'

  const INTERVALO_ATUALIZACAO_MS = 60000
  const carteira = document.documentElement.dataset.carteira || 'VEICULOS'

  const formatarInteiro = new Intl.NumberFormat('pt-BR', {
    maximumFractionDigits: 0,
  })

  const formatarMoeda = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })

  const normalizarTexto = (texto) =>
    texto
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .trim()
      .toLowerCase()

  const atualizarCards = (resumo) => {
    if (!resumo) return

    const campos = {
      'qtd promessas': ['quantidade_promessas', formatarInteiro],
      'valor promessas': ['valor_promessas', formatarMoeda],
      tkm: ['tkm', formatarMoeda],
      'valor de honorarios': ['valor_honorarios', formatarMoeda],
    }

    document.querySelectorAll('h6').forEach((titulo) => {
      const configuracao = campos[normalizarTexto(titulo.textContent)]
      if (!configuracao) return

      const [campo, formatador] = configuracao
      const valor = resumo[campo]
      if (valor === null || valor === undefined || valor === '') return

      const elementoValor = titulo.parentElement.querySelector('.text-xl.font-semibold')
      if (elementoValor) elementoValor.textContent = formatador.format(Number(valor))
    })
  }

  const atualizarGrafico = (grafico, dados) => {
    if (!grafico || !dados || !Array.isArray(dados.valores) || dados.valores.length === 0) return

    grafico.data.labels = dados.labels || []
    grafico.data.datasets[0].data = dados.valores.map(Number)
    grafico.update()
  }

  const carregarDashboard = async () => {
    try {
      const resposta = await fetch(`api/dashboard.php?carteira=${encodeURIComponent(carteira)}`, {
        method: 'GET',
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      })

      const corpo = await resposta.json()
      if (!resposta.ok || !corpo.success) {
        throw new Error(corpo.message || `Erro HTTP ${resposta.status}`)
      }

      const dados = corpo.data
      atualizarCards(dados.resumo)

      if (typeof barChart !== 'undefined') atualizarGrafico(barChart, dados.comparacao_mensal)
      if (typeof doughnutChart !== 'undefined') atualizarGrafico(doughnutChart, dados.ultimos_dias)
      if (typeof lineChart !== 'undefined') atualizarGrafico(lineChart, dados.grafico_linha)

      if (typeof activeUsersChart !== 'undefined') {
        atualizarGrafico(activeUsersChart, dados.acordos_tempo_real)
      }

      if (dados.acordos_tempo_real?.total !== null && dados.acordos_tempo_real?.total !== undefined) {
        const contador = document.getElementById('usersCount')
        if (contador) contador.textContent = formatarInteiro.format(Number(dados.acordos_tempo_real.total))
      }
    } catch (erro) {
      console.warn('Dashboard mantido com os dados visuais atuais:', erro.message)
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    carregarDashboard()

    window.setInterval(() => {
      if (!document.hidden) carregarDashboard()
    }, INTERVALO_ATUALIZACAO_MS)
  })
})()
