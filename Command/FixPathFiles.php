<?php

namespace Akyos\FileManagerBundle\Command;

use Akyos\FileManagerBundle\Entity\File;
use Akyos\FileManagerBundle\Service\UploadsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'file-manager:fix-path-file')]
class FixPathFiles extends Command
{
	/** @var EntityManagerInterface */
	private $em;
	/** @var ParameterBagInterface $parameterBag */
	private $parameterBag;
	/** @var KernelInterface $kernel */
	private $kernel;
	/** @var UploadsService $uploadsService */
	private $uploadsService;
	
	public function __construct(EntityManagerInterface $em, ParameterBagInterface $parameterBag, KernelInterface $kernel, UploadsService $uploadsService)
	{
		parent::__construct();
		$this->em = $em;
		$this->parameterBag = $parameterBag;
		$this->kernel = $kernel;
		$this->uploadsService = $uploadsService;
	}
	
	protected function configure()
	{
		$this
			->setDescription('Fix les path des files.');
	}
	
	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$io = new SymfonyStyle($input, $output);

		$fileRepository = $this->em->getRepository(File::class);

		foreach ($fileRepository->findAll() as $file) {
		    if (
		        (strpos($file->getFile(), '//') !== false)
                or (strpos($file->getFile(), '///') !== false)
                or (strpos($file->getFile(), '////') !== false)
            ) {
                /**
                 * Problème
                 *   - Il y a des entités qui on des files rattaché à ceux qu'on veut supprimer
                 *   - donc si on supprime, ça pète le site, le rendu des images puisqu'il y en a plus
                 *
                 *   - il faudrait retrouver les champs qui on comme fonction la récupération de fichier et réassigné le bon fichier avec le bon path
                 *
                 * Solution Possible
                 *   - parcourir tous les forms pour savoir quelles sont les propriétés des entités qui sont bind au fileManager (fileManagerType, fileManagerCollectionType)
                 *   - et re faire la manipulation de parcours de tous les paths qui sont pas bon en devinant celui qui est bon
                 *   - retrouver les champs qui on l'id du pas bon et remettre le bon
                 */
                $this->em->remove($file);
                $this->em->flush();
            }
        }
		
		$io->success('Changement terminé.');
		
		return 0;
	}
}
