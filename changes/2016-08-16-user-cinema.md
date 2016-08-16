```

--
-- 表的结构 `user_director`
--

CREATE TABLE IF NOT EXISTS `user_director` (
  `id` int(11) NOT NULL,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `director_id` int(10) unsigned NOT NULL DEFAULT '0',
  `add_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='大区经理和总监的关系表';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_director`
--
ALTER TABLE `user_director`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_director`
--
ALTER TABLE `user_director`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


--
-- 表的结构 `user_cinema_assistant`
--

CREATE TABLE IF NOT EXISTS `user_cinema_assistant` (
  `id` int(11) NOT NULL,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `director_id` int(10) unsigned NOT NULL DEFAULT '0',
  `add_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='影院专员和总监的关系表';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_cinema_assistant`
--
ALTER TABLE `user_cinema_assistant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`,`director_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_cinema_assistant`
--
ALTER TABLE `user_cinema_assistant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 表的结构 `user_division`
--

CREATE TABLE IF NOT EXISTS `user_division` (
  `id` int(11) NOT NULL,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `division_id` int(10) unsigned NOT NULL DEFAULT '0',
  `add_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='事业部和总监的关系';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_division`
--
ALTER TABLE `user_division`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_division`
--
ALTER TABLE `user_division`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

```